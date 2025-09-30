<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - Redirect</title>
</head>
<body>
    <script>
        // Redirect to login page with register panel active
        window.location.href = "{{ route('login') }}#register";
    </script>
</body>
</html>
