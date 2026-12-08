<x-mail::message>
# Thanks{{ $brief->contact_name ? ', '.$brief->contact_name : '' }}!

Your logo brief{{ $brief->business_name ? ' for **'.$brief->business_name.'**' : '' }} has reached our design team.

@if ($brief->skipped_at_step)
You chose to skip the remaining questions — a member of our team will contact you shortly to talk through your ideas.
@else
A designer will review your answers and get in touch if anything needs clarifying.
@endif

@if (! $brief->package_id)
When you are ready, choose a package to get started:

<x-mail::button :url="route('select-package', ['category' => 'logo-packages', 'brief' => $brief->uuid])">Choose a package</x-mail::button>
@endif

{{ config('brand.name') }}
</x-mail::message>
