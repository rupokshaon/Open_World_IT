@component('mail::message')
# New Contact Message

**Name:** {{ $contact->name }}  
**Email:** {{ $contact->email }}  
**Country:** {{ $contact->country ?? 'N/A' }}  
**State / City:** {{ $contact->state ?? '-' }} / {{ $contact->city ?? '-' }}  
**Phone:** {{ $contact->phone ?? '-' }}  
**How found us:** {{ $contact->find_us ?? '-' }}

**Message**
{{ $contact->message }}

Thanks,<br>
❤️Future Digital IT❤️
@endcomponent
