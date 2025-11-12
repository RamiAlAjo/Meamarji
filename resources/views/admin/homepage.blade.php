@extends('admin.layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">


<div class="container">
    <h1 class="dashboard-title">Admin Dashboard</h1>


    <!-- Welcome Card -->
    <div class="card mb-4">
        <div class="card-header">Welcome</div>
        <div class="card-body">
            <h5 class="card-title">Hello, {{ $user->name }}</h5>
            <p class="card-text">Overview of your system's activity.</p>
        </div>
    </div>

   
   
<!-- Chart.js (correct UMD version) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    // Ensure Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js failed to load. Check the CDN or include the script locally.');
    } else {
        // Chart rendering logic here...
    }
</script>



@endsection
