@component('mail::message')
# Contact Form Submission

**Name:** {{ $contact->name }}  
**Email:** {{ $contact->email }}  
**Phone:** {{ $contact->phone }}  
**With File:** {{ $contact->with_file ? 'Yes' : 'No' }}

@isset($contact->message)
**Message:**
{{ $contact->message }}
@endisset

Thanks,<br>
{{ config('app.name') }}
@endcomponent
