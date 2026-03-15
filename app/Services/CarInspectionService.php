<?php


namespace App\Services;
use App\Events\Marketing\CarInspectionServiceCarDetails;
use App\Events\Marketing\CarInpesctionServiceBookedSuccess;
use App\Mail\SendEmail;
use App\Models\InspectionMedia;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\InspectionLead;
use App\Models\InspectionReport;
use App\Models\InspectionReportField;
use App\Models\InspectionReportFieldOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadInspectionMediaToS3;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;



class CarInspectionService
{
    public static function incompleteLead($request){

        $authUser = Auth::user();

        $status = 'incomplete';

        $data = [
            'uuid'            => (string) Str::uuid(),
            'name'       => $request->full_name ?? null,
            'phone'           => $request->phone ?? null,
            'status'          => $status,
            'inspector_id' => ($authUser && $authUser->hasRole('inspector'))
                ? $authUser->id
                : null,
        ];
        $incomplete = InspectionLead::create($data);
        if ($incomplete){
            self::sendNotifications($incomplete->id);
        }

        return $incomplete;
    }

    public static function inspectionBook($id,$request)
    {

        $authUser = Auth::user();

        $status = 'open';

        $data = [
            'name'       => $request->full_name ?? null,
            'phone'           => $request->phone ?? null,
            'email'           => $request->email ?? null,

            'model_year'      => $request->model_year ?? null,
            'make'            => $request->make ?? null,
            'model'           => $request->model ?? null,
            'variant'         => $request->variant ?? null,
            'engine_capacity' => $request->engine_capacity ?? null,
            'fuel_type'       => $request->fuel_type ?? null,
            'mileage'         => $request->mileage ?? null,
            'no_of_doors'     => $request->number_of_doors ?? null,
            'no_of_seats'     => $request->number_of_seats ?? null,
            'transmission'    => $request->transmission ?? null,

            'date_time'       => $request->date_time ?? null,
            'city'            => $request->city ?? null,
            'area'            => $request->area ?? null,

            'user_id'         => $request->user_id ?? null,
            'post_id'         => $request->post_id ?? null,
            'post_url'        => $request->post_url ?? null,

            'status'          => $status,
            'inspector_id' => ($authUser && $authUser->hasRole('inspector'))
                ? $authUser->id
                : null,
        ];
        $lead = InspectionLead::where('id',$id)->update($data);
        if ($lead){
            self::sendNotifications($id);

            // Dispatch marketing event when car inspection booking details are saved successfully
            $userName = $data['name'] ?? null;
            $location = $data['city'] ?? null;
            $number   = $data['phone'] ?? '';
            $carName  = trim(($data['make'] ?? '') . ' ' . ($data['model'] ?? '') . ' ' . ($data['variant'] ?? '')) ?: null;
            $carModel = $data['model'] ?? null;

            CarInspectionServiceCarDetails::dispatch(
                (string) $userName,
                $carName,
                $location,
                (string) $number,
                $carModel,
            );
        }

        return $lead;
    }
    public static function addcomments($id,$request)
    {
        return InspectionLead::where('id',$id)->update(['comments'=>$request['comments']]);
    }

    public static function inspectionReport(InspectionLead $lead, Request $request)
    {
        $uploads = [];

        $ids = DB::transaction(function () use ($lead, $request, &$uploads) {

            $sectionId = (int) $request->inspection_section_id;
            $fieldId   = (int) $request->inspection_field_id;
            $inspectorgroupId   = (int) $request->inspector_sub_group_id;

            $report = InspectionReport::firstOrCreate(
                [
                    'inspection_lead_id' => $lead->id,
                    'inspection_section_id' => $sectionId,
                ],
                [
                    'inspector_sub_group_id'=>$inspectorgroupId,
                    'section_score' => 0,
                    'section_percentage' => 0,
                    'section_color' => null,
                ]
            );

            $reportField = InspectionReportField::firstOrCreate(
                [
                    'inspection_report_id' => $report->id,
                    'inspection_field_id'  => $fieldId,
                ],
                [
                    'field_score' => 0,
                    'field_percentage' => 0,
                    'field_color' => null,
                    'input_value' => null,
                ]
            );

            // Field images (0-4)
            if ($request->hasFile('field_images')) {
                foreach ($request->file('field_images') as $idx => $file) {
                    if (!$file || !$file->isValid()) continue;

                    $uploads[] = [
                        'file' => $file,
                        'mediable_type' => InspectionReportField::class,
                        'mediable_id' => $reportField->id,
                        'directory' => 'fields',
                        'sort_order' => (int) $idx,
                    ];
                }
            }

            // Options + option image (0/1)
            $options     = $request->input('options', []);
            $optionFiles = $request->file('options', []);

            foreach ($options as $index => $opt) {
                $optId = $opt['option_id'] ?? null;
                $optId = ($optId === '' ? null : $optId);

                InspectionReportFieldOption::where('inspection_report_field_id', $reportField->id)
                    ->delete();

                // save the new correct selection
                $optionid=InspectionReportFieldOption::updateOrCreate(
                    [
                        'inspection_report_field_id' => $reportField->id,
                        'inspection_field_option_id' => $optId,
                    ],
                    [
                        'value'       => $opt['value'] ?? null,
                        'score'       => $opt['score'] ?? 0,
                        'coordinates' => $opt['coordinates'] ?? null,
                    ]
                );

                if (isset($optionFiles[$index]['image']) && $optionFiles[$index]['image']?->isValid()) {
                    $uploads[] = [
                        'file' => $optionFiles[$index]['image'],
                        'mediable_type' => InspectionReportFieldOption::class,
                        'mediable_id' => $optionid->id,
                        'directory' => 'options',
                        'sort_order' => 0,
                    ];
                }
        }

            // uploads after commit
            DB::afterCommit(function () use (&$uploads) {
                foreach ($uploads as $job) {
                    try {
                        $mediable = $job['mediable_type']::find($job['mediable_id']);
                        if (!$mediable) continue;

                        self::uploadMediaFileLocal(
                            $job['file'],
                            $mediable,
                            $job['directory'],
                            $job['sort_order']
                        );
                    } catch (\Exception $e) {

                    }
                }
            });

            return [
                'report_id' => $report->id,
                'report_field_id' => $reportField->id,
            ];
        });

        // ✅ Fetch latest data with media relations (after commit)

        $reportField = InspectionReportField::query()
            ->select('id','inspection_report_id','inspection_field_id')
            ->with([
                'media' => function ($q) {
                    $q->select('id','name','disk','local_path','s3_path','mediable_id','mediable_type','sort_order')
                        ->orderBy('sort_order');
                },
                'options' => function ($q) {
                    $q->select('id','inspection_report_field_id','inspection_field_option_id');
                },
                'options.media' => function ($q) {
                    $q->select('id','name','disk','local_path','s3_path','mediable_id','mediable_type','sort_order')
                        ->orderBy('sort_order');
                },
            ])
            ->findOrFail($ids['report_field_id']);



        return $reportField;

    }

    public static function uploadMediaFileLocal($file, $mediable, $directory, $sortOrder = 0)
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'im_' . Str::random(12) . '_' . time() . '.' . $ext;

        try{


        // ✅ store to LOCAL disk (storage/app/...)
        $localPath = $file->storeAs("uploads/inspection/{$directory}", $filename, 'public');

        // ✅ create DB row as pending (no S3 yet)
        $media = InspectionMedia::create([
            'name'          => $filename,
            'disk'          => 'local',
            'local_path'    => $localPath,
            'status'        => 'pending',
            'mediable_id'   => $mediable->getKey(),
            'mediable_type' => get_class($mediable),
            'sort_order'    => $sortOrder,
        ]);
        }catch (\Exception $e){
            activity()
                //->performedOn($lead)
                ->causedBy(auth()->user())
                ->useLog('inspection images')
                ->log($e->getMessage());
        }
        try {
            // ✅ queue upload (do it AFTER COMMIT)
            UploadInspectionMediaToS3::dispatch($media->id)->afterCommit();
        }catch (\Exception $e){
            activity()
                //->performedOn($lead)
                ->causedBy(auth()->user())
                ->useLog('inspection s3 media')
                ->log($e->getMessage());
        }


        return $media;
    }
    public static function deleteInspectionMedia(InspectionMedia $media)
    {
        return DB::transaction(function () use ($media) {

            // 1️⃣ Delete file based on disk
            if ($media->disk === 's3' && $media->s3_path) {
                Storage::disk('s3')->delete($media->s3_path);
            }else{
                if (Storage::disk('public')->exists($media->local_path)) {
                    Storage::disk('public')->delete($media->local_path);
                }
            }
            // 2️⃣ Delete DB record
            return (bool) $media->delete();
        });
    }


    public static function getReportsBySubGroups(int $leadId, array $groupIds)
    {
        $groupIds = array_values(array_filter(array_map('intval', $groupIds)));

        return InspectionReport::query()
            ->select([
                'id',
                'inspection_lead_id',
                'inspection_section_id',
            ])
            ->where('inspection_lead_id', $leadId)
            ->whereIn('inspector_sub_group_id', $groupIds)
            ->with([
                'reportFields' => function ($q) {
                    $q->select([
                        'id',
                        'inspection_report_id',
                        'inspection_field_id',
                    ])
                        ->orderBy('id');
                },

                'reportFields.media' => function ($q) {
                    $q->select([
                        'id',
                        'name',
                        'disk',
                        'local_path',
                        's3_path',
                        'mediable_id',
                        'mediable_type',
                        'sort_order',
                        'status',
                    ])
                        ->orderBy('sort_order');
                },

                'reportFields.options' => function ($q) {
                    $q->select([
                        'id',
                        'inspection_report_field_id',
                        'inspection_field_option_id',
                    ])
                        ->orderBy('id');
                },

                'reportFields.options.media' => function ($q) {
                    $q->select([
                        'id',
                        'name',
                        'disk',
                        'local_path',
                        's3_path',
                        'mediable_id',
                        'mediable_type',
                        'sort_order',
                        'status',
                    ])
                        ->orderBy('sort_order');
                },
            ])
            ->orderBy('inspection_section_id')
            ->get();
    }
    public static function getInspectorReport(int $leadId)
    {
        return InspectionReport::query()
            ->select([
                'id',
                'inspection_lead_id',
                'inspection_section_id',
                'inspector_sub_group_id',
                'section_score',
                'section_percentage',
                'section_color',
                'created_at',
                'updated_at',
            ])
            ->where('inspection_lead_id', $leadId)
            ->with([
                'inspectorSubGroup:id,name,inspection_group_id',
                'reportFields' => function ($q) {
                    $q->select([
                        'id',
                        'inspection_report_id',
                        'inspection_field_id',
                        'field_score',
                        'field_percentage',
                        'field_color',
                    ])
                        ->orderBy('id');
                },

                'reportFields.media' => function ($q) {
                    $q->select([
                        'id',
                        'name',
                        'disk',
                        'local_path',
                        's3_path',
                        'status',
                        'mediable_id',
                        'mediable_type',
                        'sort_order',
                    ])
                        ->orderBy('sort_order');
                },

                'reportFields.options' => function ($q) {
                    $q->select([
                        'id',
                        'inspection_report_field_id',
                        'inspection_field_option_id',
                        'value',
                        'score',
                    ])
                        ->orderBy('id');
                },

                'reportFields.options.media' => function ($q) {
                    $q->select([
                        'id',
                        'name',
                        'disk',
                        'local_path',
                        's3_path',
                        'status',
                        'mediable_id',
                        'mediable_type',
                        'sort_order',
                    ])
                        ->orderBy('sort_order');
                },
            ])
            ->orderBy('inspection_section_id')
            ->orderBy('inspector_sub_group_id')
            ->get();
    }
    public static function getInspectionReport($leadUuid)
    {
        $lead = InspectionLead::query()
            ->where('uuid', $leadUuid) // or ->findOrFail($leadId)
            ->with([
                'reports.section:id,name,sort_order,inspection_group_id',
                'reports.reportFields' => function ($q) {
                    $q->select('id','inspection_report_id','inspection_field_id','field_score','field_percentage','field_color')
                        ->with([
                            'media:id,name,disk,local_path,s3_path,mediable_id,mediable_type,sort_order,status',
                            'field:id,name,type,score,sort_order,inspection_section_id,inspection_sub_group_id',
                            'field.subGroup:id,name,inspection_group_id',
                            //'field.options:id,name,score,sort_order,inspection_field_id',
                            'selectedOptions' => function ($qq) {
                                $qq->select('id','inspection_report_field_id','inspection_field_option_id','value','score','coordinates')
                                    ->with([
                                        'option:id,name,score,sort_order,inspection_field_id',
                                        'media:id,name,disk,local_path,s3_path,mediable_id,mediable_type,sort_order,status',
                                    ]);
                            },
                        ]);
                },
            ])
            ->firstOrFail();

        $data = [
            'id' => $lead->id,
            'uuid' => $lead->uuid,
            'status' => $lead->status,
            'report' => $lead->reports->map(function ($report) {

                $grouped = $report->reportFields
                        ->sortBy(fn($rf) => $rf->field?->sort_order ?? 0)
                ->groupBy(fn($rf) => $rf->field?->inspection_sub_group_id ?? 0);

            $subGroups = $grouped->map(function ($fields, $subGroupId) {

                $subGroup = optional($fields->first()->field->subGroup);

                return [
                    'id' => (int) $subGroupId ?: null,
                    'name' => (int) $subGroupId ? $subGroup->name : null,

                    'fields' => $fields->map(function ($rf) {

                        return [
                            'report_field_id' => $rf->id,
                            'field_id' => $rf->inspection_field_id,
                            'name' => $rf->field->name,
                            'type' => $rf->field->type,

                            'field_score' => $rf->field_score,
                            'field_percentage' => $rf->field_percentage,
                            'field_color' => $rf->field_color,

                            'media' => $rf->media->map(fn($m) => [
                                'id' => $m->id,
                                'name' => $m->name,
                                'disk' => $m->disk,
                                'local_path' => $m->local_path,
                                's3_path' => $m->s3_path,
                                'status' => $m->status,
                                'sort_order' => $m->sort_order,
                            ]),

                            // ✅ ONLY SELECTED OPTIONS
                            'options' => $rf->selectedOptions->map(function ($selected) {

                                return [
                                    'report_field_option_id' => $selected->id,
                                    'option_id' => $selected->inspection_field_option_id,
                                    'name' => optional($selected->option)->name, // master option name
                                    'value' => $selected->value,
                                    'score' => $selected->score,
                                    'coordinates' => $selected->coordinates,

                                    'media' => $selected->media->map(fn($m) => [
                                        'id' => $m->id,
                                        'name' => $m->name,
                                        'disk' => $m->disk,
                                        'local_path' => $m->local_path,
                                        's3_path' => $m->s3_path,
                                        'status' => $m->status,
                                        'sort_order' => $m->sort_order,
                                    ]),
                                ];
                            })->values(),
                        ];
                    })->values(),
                ];
            })->values();

            return [
                'id' => $report->id,
                'section' => [
                    'id' => $report->section->id,
                    'name' => $report->section->name,
                ],
                'section_score' => $report->section_score,
                'section_percentage' => $report->section_percentage,
                'section_color' => $report->section_color,

                'sub_groups' => $subGroups,
            ];
        }),
        ];

        return $data;
    }
    public static function calculateScore($leadid)
    {
        $lead = InspectionLead::query()
            ->where('id', $leadid)
            ->with([
                'reports.section',
                'reports.reportFields',
                'reports.reportFields.field',
                'reports.reportFields.options',
            ])
            ->firstOrFail();
        if ($lead){
            foreach ($lead->reports as $report){
                $sectionScore       = $report->section->score;
                $sectionColor       = '#E5E5E5' ;
                $sectionPercentage  = 0;
                $totalScore         = 0;

                foreach ($report->reportFields as $field){
                    $fieldScore       = $field->field->score;
                    $fieldObtainScore = 0;
                    $fieldcolor       = '#E5E5E5';
                    $fieldPercentage  = 0;

                    $optionScore      = $field->options->sum('score');
                    $result =$fieldScore - $optionScore;
                    $fieldObtainScore = $result < 0 ? 0:$result;
                    $totalScore += $fieldObtainScore;

                    // Calculate percentage for this field
                    $fieldPercentage = ($fieldScore > 0) ? ($fieldObtainScore / $fieldScore) * 100 : 0;

                    // Determine color
                    if ($fieldScore != 0){
                        if ($fieldPercentage < 10) {
                            $fieldcolor = '#FFB3B2'; //red
                        } elseif ($fieldPercentage >= 10 && $fieldPercentage < 30) {
                            $fieldcolor = '#FFE4B3'; // orange
                        } elseif ($fieldPercentage >= 30 && $fieldPercentage < 60) {
                            $fieldcolor = '#FFF28F'; // yellow
                        } elseif ($fieldPercentage >= 60 && $fieldPercentage < 80) {
                            $fieldcolor = '#99C9FF'; //blue
                        } elseif ($fieldPercentage >= 80 && $fieldPercentage <= 100) {
                            $fieldcolor = '#B2FFB3'; //green
                        }
                    }
                    $field->update(['field_score'=>$fieldObtainScore,'field_percentage'=>$fieldPercentage,'field_color'=>$fieldcolor]);

                }
                // Calculate the percentage of the obtained score out of section score
                $sectionPercentage = ($sectionScore > 0) ? ($totalScore / $sectionScore) * 100 : 0;
                $sectionPercentage = round($sectionPercentage, 2);
                // Determine color based on percentage
                if ($sectionPercentage < 10) {
                    $sectionColor = '#FFB3B2'; //red
                } elseif ($sectionPercentage >= 10 && $sectionPercentage < 30) {
                    $sectionColor = '#FFE4B3'; // orange
                } elseif ($sectionPercentage >= 30 && $sectionPercentage < 60) {
                    $sectionColor = '#FFF28F'; // yellow
                } elseif ($sectionPercentage >= 60 && $sectionPercentage < 80) {
                    $sectionColor = '#99C9FF'; //blue
                } elseif ($sectionPercentage >= 80 && $sectionPercentage <= 100) {
                    $sectionColor = '#B2FFB3'; //green
                }
                $report->update(['section_score'=>$totalScore,'section_percentage'=>$sectionPercentage,'section_color'=>$sectionColor]);
            }
        }

        return $lead;
    }
    public static function viewFaultOnly($leadUuid)
    {
        $lead = InspectionLead::query()
            ->where('uuid', $leadUuid)
            ->with([
                'reports.section:id,name,sort_order,inspection_group_id',
                'reports.reportFields' => function ($q) {
                    $q->select('id','inspection_report_id','inspection_field_id','field_score','field_percentage','field_color')
                        ->where('field_percentage', '<', 100) // ✅ only incomplete fields
                        ->with([
                            'field:id,name,type,sort_order,inspection_section_id,inspection_sub_group_id',
                            'field.subGroup:id,name,inspection_group_id',
                            'media:id,name,disk,local_path,s3_path,mediable_id,mediable_type,sort_order,status',
                            'selectedOptions' => function ($qq) {
                                $qq->select('id','inspection_report_field_id','inspection_field_option_id','value','score','coordinates')
                                    ->with([
                                        'option:id,name,inspection_field_id',
                                        'media:id,name,disk,local_path,s3_path,mediable_id,mediable_type,sort_order,status',
                                    ]);
                            },
                        ]);
                },
            ])
            ->firstOrFail();

        $reports = $lead->reports
            ->filter(fn ($r) => $r->reportFields->isNotEmpty())
            ->values()
            ->map(function ($report) {
                $grouped = $report->reportFields
                        ->sortBy(fn($rf) => $rf->field?->sort_order ?? 0)
                    ->groupBy(fn($rf) => $rf->field?->inspection_sub_group_id ?? 0);

                $subGroups = $grouped->map(function ($fields, $subGroupId) {
                    $subGroup = optional($fields->first()->field->subGroup);

                    return [
                        'id' => (int) $subGroupId ?: null,
                        'name' => (int) $subGroupId ? $subGroup->name : null,

                        'fields' => $fields->values()->map(function ($rf) {
                            return [
                                'report_field_id' => $rf->id,
                                'field_id' => $rf->inspection_field_id,
                                'name' => $rf->field->name,
                                'type' => $rf->field->type,

                                'field_score' => $rf->field_score,
                                'field_percentage' => $rf->field_percentage,
                                'field_color' => $rf->field_color,

                                // field media
                                'media' => $rf->media->map(fn($m) => [
                                    'id' => $m->id,
                                    'name' => $m->name,
                                    'disk' => $m->disk,
                                    'local_path' => $m->local_path,
                                    's3_path' => $m->s3_path,
                                    'status' => $m->status,
                                    'sort_order' => $m->sort_order,
                                ])->values(),

                                'options' => $rf->selectedOptions->map(function ($selected) {
                                    return [
                                        'report_field_option_id' => $selected->id,
                                        'option_id' => $selected->inspection_field_option_id,
                                        'name' => optional($selected->option)->name,
                                        'value' => $selected->value,
                                        'score' => $selected->score,
                                        'coordinates' => $selected->coordinates,

                                        'media' => $selected->media->map(fn($m) => [
                                            'id' => $m->id,
                                            'name' => $m->name,
                                            'disk' => $m->disk,
                                            'local_path' => $m->local_path,
                                            's3_path' => $m->s3_path,
                                            'status' => $m->status,
                                            'sort_order' => $m->sort_order,
                                        ])->values(),
                                    ];
                                })->values(),
                            ];
                        }),
                    ];
                })->values();

                return [
                    'id' => $report->id,
                    'section' => [
                        'id' => $report->section->id,
                        'name' => $report->section->name,
                    ],
                    'section_score' => $report->section_score,
                    'section_percentage' => $report->section_percentage,
                    'section_color' => $report->section_color,

                    'sub_groups' => $subGroups,
                ];
            });

        return response()->json([
            'data' => [
                'lead' => [
                    'id' => $lead->id,
                    'uuid' => $lead->uuid,
                    'status' => $lead->status,
                    'name' => $lead->name,
                    'phone' => $lead->phone,
                ],
                'reports' => $reports,
            ]
        ]);
    }
    public static function assignInspector($leadId,$request)
    {
        $lead = InspectionLead::find($leadId);
        if ($lead){
            $lead->update(['inspector_id'=>$request['inspector_id'],'status'=>'assigned']);
            self::sendNotifications($leadId);
        }
        return $lead->load(['user','Inspector']) ;
    }
    public static function updateStatus($leadId,$request)
    {
        $lead = InspectionLead::find($leadId);
        if ($lead){
            $reson = $request['reason'] ?? null;
            $dateTime = $request['date_time'] ?? $lead->date_time;
            $lead->update(['status'=>$request['status'],'reason'=>$reson,'date_time'=>$dateTime]);
            self::sendNotifications($leadId);
        }
        return $lead->load(['user','Inspector']) ;
    }
    public static function sendNotifications($leadId)
    {
        $lead = InspectionLead::with(['user','Inspector'])->find($leadId);
        if ($lead){
            $status = $lead->status;
            // if status is confirmed then trigger event car_inpesction_service_booked_success
            if ($status === 'confirm') {
                $userName = $lead->name;
                $location = trim(($lead->area ?? '') . ', ' . ($lead->city ?? '')) ?: ($lead->city ?? null);
                $number   = $lead->phone ?? '';
                $carName  = trim(($lead->make ?? '') . ' ' . ($lead->model ?? '') . ' ' . ($lead->variant ?? '')) ?: null;
                $carModel = $lead->model ?? null;

                CarInpesctionServiceBookedSuccess::dispatch(
                    (string) $userName,
                    $carName,
                    $location,
                    (string) $number,
                    $carModel,
                );
            }

            $frontUrl = config('app.frontend_url');
            $customerName = $lead->name;
            $customerEmail = $lead->email;
            $customerPhone = $lead->phone;
            $customerId = $lead->user_id;
            $leadReference = $lead->uuid;
            $leadLink = $frontUrl.'/car-inspection?lead='.$lead->uuid;
            $leadReportLink = '';
            $date ='';
            $time ='';

            if ($lead->date_time) {
                $dateTime = Carbon::parse($lead->date_time);

                $date = $dateTime->format('Y-m-d');
                $time = $dateTime->format('H:i:s');
            }
            $notification = null;
            $sms = null;
            $email = null;

            switch ($status) {
                case 'incomplete':
                    $notification ="Complete your car inspection request to proceed";
                    $sms = "Hi {$customerName}, thanks for requesting a car inspection
                            We need a few more details to proceed.
                            Please complete your request here: {$leadLink}
                            Lead Referance ID : {$leadReference}
                            If you need any assistance, feel free to contact our support team.
                            Call our UAN xxxxxxxx
                            Best regards,
                            *Team WiseWheels*";
                    break;

                case 'open':
                    $notification ="Inspection request successfully submitted. Our team will contact you shortly.";

                    $sms = "Hi {$customerName}, your car inspection request has been received
                    Our team will contact you shortly for confirmation.
                    Best regards,
                    **WiseWheels Team**";

                    $subject = "Your Car Inspection Request Has Been Received";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Your car inspection request has been successfully received.<br>
                    Our team is reviewing your details and will contact you shortly to confirm the schedule and next steps.<br>
                    Thank you for choosing WiseWheels for your car inspection needs.<br>
                    If you need any assistance, feel free to contact our support team.<br>
                    Call our UAN xxxxxxxx<br>
                    <b>Regards,</b><br>
                    *Team WiseWheels*";
                    break;

                case 'confirm':
                    $notification ="Congratulations!!  Your car inspection is confirmed";

                    $sms = "Hi {$customerName}, thanks for requesting a car inspection
                    Your car inspection is confirmed
                    {$date} | {$time}
                    {$lead->area},{$lead->city}
                    Lead Referance ID : {$leadReference}
                    Terms & Conditions
                    The vehicle must be neat and clean.
                    Please ensure the car key is available and the vehicle is parked in a well lit area.
                    The technician will wait for up to 15 minutes after this time lead will be cancelled.
                    Best regards,
                    **WiseWheels Team**";

                    $subject ="Your Car Inspection Is Confirmed";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Your car inspection has been successfully confirmed.<br>
                    Date: {$date}<br>
                    Time: {$time}<br>
                    Lead Referance ID : {$leadReference}<br>
                    Our technician will reach you.<br>
                    Thank you for trusting WiseWheels.<br>
                    <b>Terms & Conditions</b><br>
                    The vehicle must be neat and clean.<br>
                    Please ensure the car key is available and the vehicle is parked in a well lit area.<br>
                    The technician will wait for up to 15 minutes after this time lead will be cancelled.<br>
                    <b>Best regards,</b><br>
                    **WiseWheels Team**";
                    break;
                case 'refund':
                    $sms = "Hi {$customerName},
                    Your inspection has been Refunded successfully.
                    For assistance, feel free to contact us anytime.
                    Lead Referance ID : {$leadReference}
                    UAN xxxxxxxx
                    Best regards,
                    **WiseWheels Team**";

                    $subject= "Inspection Refund Update";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Your request for Refund has been successfully processed.<br>
                    New Schedule:<br>
                    {{NewDate}} | {{NewTime}}<br>
                    Lead Referance ID : {$leadReference}<br>
                    For any questions, please reach out to our support team.<br>
                    <b>Regards,</b><br>
                    **Team WiseWheels **";
                    break;

                case 'reschedule':
                    $sms = "Hi {$customerName},
                    Your inspection has been Rescheduled successfully.
                    For assistance, feel free to contact us anytime.
                    Lead Referance ID : {$leadReference}
                    UAN xxxxxxxx
                    Best regards,
                    **WiseWheels Team**";

                    $subject= "Inspection Reschedule Update";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Your request for Reschedule has been successfully processed.<br>
                    New Schedule:<br>
                    {$date} | {$time}<br>
                    Lead Referance ID : {$leadReference}<br>
                    For any questions, please reach out to our support team.<br>
                    <b>Regards,</b><br>
                    **Team WiseWheels **";
                    break;

                case 'assigned':
                    $notification ="Technician assigned for your car inspection";

                    $sms = "Hi {$customerName}, thanks for requesting a car inspection
                    Your car inspection is confirmed
                    Technician assigned for your inspection
                    {$lead->date_time} | {$lead->area}
                    Lead Referance ID : {$leadReference}
                    Looking forward to serving you.
                    Regards,
                    **Team WiseWheels **";

                    $subject ="Technician Assigned for Your Car Inspection - Wisewheels";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    A technician has been assigned to your car inspection.<br>
                    Technician: {$lead->Inspector->name}<br>
                    Date & Time: {$lead->date_time}<br>
                    Location: {$lead->area}<br>
                    Lead Referance ID : {$leadReference}<br>
                    <b>Terms & Conditions</b><br>
                    The vehicle must be neat and clean.<br>
                    Please ensure the car key is available and the vehicle is parked in a well lit area.<br>
                    The technician will wait for up to 15 minutes after this time lead will be cancelled.<br>
                    Technician will call you 30 mins before inspection time.<br>
                    Looking forward to serving you.<br>
                    <b>Regards,</b><br>
                    **Team WiseWheels **";
                    break;

                case 'complete':
                    $notification ="{$customerName} Your requested Inspection completed.click here to see full report.";
                    $sms = "Dear {$customerName},
                    Your car inspection is now complete.
                    Your car inspection is complete
                    Download your auction sheet here: {$leadReportLink}
                    To post free ad Click here to get the best deal for your car.
                    Regards,
                    **Team WiseWheels **";
                    $subjct = "Your Car Inspection Report Is Ready";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Your car inspection is now complete.<br>
                    You can view and download your auction sheet here:<br>
                    <a href='{$leadReportLink}'>{$leadReportLink}</a><br>
                    To post free ad Click here to get the best deal for your car.<br>
                    Thank you for choosing WiseWheels. We look forward to assisting you again.<br>
                    <b>Warm regards,</b><br>
                    **WiseWheels Inspections Team**";
                    break;

                case 'rejected':
                    $notification ="Inspection request rejected due to: {{RejectionReason}}";
                    $sms = "Hi {$customerName},
                    Your car inspection request could not be processed due to the following reason:
                    {$lead->reson}
                    Lead Referance ID : {$leadReference}
                    If you’d like to proceed again or need help, please contact our support team.";

                    $subject ="Update on Your Car Inspection Request";
                    $email = "<h2>Dear {$customerName},</h2><br>
                    Thank you for your interest in our car inspection service.<br>
                    Unfortunately, we are unable to proceed with your inspection request at this time due to the following reason:<br>
                    *Reason:* {$lead->reson}<br>
                    Lead Referance ID : {$leadReference}<br>
                    If you believe this was a mistake or would like to reschedule, please feel free to contact our support team or submit a new request.<br>
                    We appreciate your understanding and look forward to assisting you in the future.<br>
                    <b>Best regards,</b>
                    **Team WiseWheels **";
                    break;
            }
            try {
                //sms
                if (!empty($customerPhone) && !empty($sms))
                {
                    WhatsappService::sendWhatsappMessage($customerPhone,$sms);
                }
            }catch (\Exception $e){
                activity()
                    ->performedOn($lead)
                    ->causedBy(auth()->user())
                    ->useLog('inspection sms')
                    ->log($e->getMessage());
            }
            try {
                //Email
                if (!empty($customerEmail) && !empty($email))
                {
                    Mail::to($customerEmail)->send(new SendEmail('emails.inspection.inspection',$subject,$email,null,null));
                }

            }catch (\Exception $e){
                activity()
                    ->performedOn($lead)
                    ->causedBy(auth()->user())
                    ->useLog('inspection email')
                    ->log($e->getMessage());
            }
            try {
                //Notification

            }catch (\Exception $e){

            }
        }
    }

}
