<table cellpadding="6" style="border-collapse:collapse">
    <tr><td><strong>Doctor</strong></td><td>{{ $appointment->doctor->user->name }} ({{ $appointment->doctor->specialization }})</td></tr>
    <tr><td><strong>Patient</strong></td><td>{{ $appointment->patient->user->name }}</td></tr>
    <tr><td><strong>Service</strong></td><td>{{ $appointment->service->service_name }}</td></tr>
    <tr><td><strong>Date</strong></td><td>{{ $appointment->appointment_date->format('F j, Y') }}</td></tr>
    <tr><td><strong>Time</strong></td><td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</td></tr>
</table>