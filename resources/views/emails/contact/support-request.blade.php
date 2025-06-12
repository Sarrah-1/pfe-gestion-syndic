@component('mail::message')
# New Support Request Received

You have received a new support request from your application's contact form.

---

*From:* {{ $data['name'] }}
*Email:* [{{ $data['email'] }}](mailto:{{ $data['email'] }})
*Subject:* {{ $data['subject'] }}

---

@component('mail::panel')
*Message:*<br>
{{ $data['message'] }}
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent