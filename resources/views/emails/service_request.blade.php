<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Service Request</title>
</head>
<body>
    <h2>New Service Request Received</h2>
    <p><strong>Project Name:</strong> {{ $service->project_name }}</p>
    <p><strong>Description:</strong> {{ $service->project_description }}</p>
    <p><strong>Type:</strong> {{ $service->service_type }}</p>
    <p><strong>Complexity:</strong> {{ $service->complexity }}</p>
    <p><strong>Timeline:</strong> {{ $service->timeline }}</p>
    <p><strong>Contact:</strong> {{ $service->contact_email }} | {{ $service->contact_phone }}</p>
    <p><strong>Status:</strong> {{ $service->status }}</p>
</body>
</html>
