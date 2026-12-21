@component('mail::message')
# New Appointment Scheduled

**Date & Time:** {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d M Y, h:i A') }}  
**Name:** {{ $appointment->name }}  
**Email:** {{ $appointment->email }}  

**Notes:**  
{{ $appointment->notes ?? 'N/A' }}

Thanks,<br>
❤️Future Digital IT❤️
@endcomponent
