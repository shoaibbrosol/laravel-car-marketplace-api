@php
    /** @var array<int> $attributeIds */
    /** @var string $timestamp */
    /** @var \App\Models\User|null $user */
    /** @var string $roleNames */
@endphp

<p>Hello {{ optional($user)->name ?? 'User' }},</p>

<p>The deletion process for the following attribute IDs has completed at {{ $timestamp }}.</p>

<p><strong>Deleted Attribute IDs:</strong></p>
<p>{{ implode(', ', $attributeIds) }}</p>

<p><strong>Initiated By:</strong> {{ optional($user)->name ?? 'System' }}</p>
<p><strong>Role(s):</strong> {{ $roleNames }}</p>

<p>Regards,<br>WW API</p>
