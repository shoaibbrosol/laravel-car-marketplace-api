<?php

namespace App\Services;

use App\Mail\SendEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GenericEmail
{
    private static $instance;

    private $to_email;
    private $from_email;
    private $subject;
    private $view;
    private $data;
    private $message;
    private $from_name;
    private $attachments;

    /**
     * Create a new instance of GenericEmail and store it statically.
     */
    public function __construct(
        $to_email,
        $subject,
        $view,
        $data = [],
        $message = '',
        $attachments = [],
        $from_name = null,
        $from_email = null
    ) {
        $this->to_email = $to_email;
        $this->subject = $subject;
        $this->view = $view;
        $this->data = $data;
        $this->message = $message;
        $this->attachments = $attachments;
        $this->from_name = $from_name ?? env('MAIL_FROM_NAME');
        $this->from_email = $from_email ?? env('MAIL_FROM_ADDRESS');

        self::$instance = $this;
    }

    /**
     * Send email using the stored instance.
     */
    public static function sendEmail(): void
    {
        try {
            if (!self::$instance) {
                throw new \Exception('GenericEmail instance not initialized. Please create it first.');
            }

            $email = self::$instance;

            Mail::to($email->to_email)->send(
                new SendEmail(
                    $email->view,
                    $email->subject,
                    $email->data,
                    $email->from_email,
                    $email->from_name,
                    $email->attachments
                )
            );
        } catch (\Throwable $th) {
            Log::error($th);
        }
    }
}
