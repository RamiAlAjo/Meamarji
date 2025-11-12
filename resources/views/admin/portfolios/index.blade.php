@extends('admin.layouts.app')

@section('content')
<div class="container">
    <h1>Portfolio (Single)</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($portfolio)
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $portfolio->title }}</h5>
                <p class="card-text">{!! nl2br(e($portfolio->description)) !!}</p>

                @if($portfolio->resume)
                    @php
                        $extension = pathinfo($portfolio->resume, PATHINFO_EXTENSION);
                        $isPdf = in_array(strtolower($extension), ['pdf']);
                        $isDoc = in_array(strtolower($extension), ['doc', 'docx']);
                    @endphp

                    <div class="mt-4">
                        <h6>Resume Preview</h6>

                        @if($isPdf)
                            <div class="border rounded overflow-hidden" style="height: 600px;">
                                <iframe
                                    src="{{ $portfolio->resume_url }}#toolbar=0&navpanes=0&scrollbar=0"
                                    width="100%"
                                    height="100%"
                                    style="border: none;"
                                    title="PDF Preview">
                                    <p>Your browser does not support PDF preview. 
                                       <a href="{{ $portfolio->resume_url }}" target="_blank">Download PDF</a>
                                    </p>
                                </iframe>
                            </div>

                        @elseif($isDoc)
                            <div class="border rounded overflow-hidden" style="height: 600px;">
                                <iframe
                                    src="https://docs.google.com/gview?url={{ urlencode($portfolio->resume_url) }}&embedded=true"
                                    width="100%"
                                    height="100%"
                                    style="border: none;"
                                    title="Document Preview">
                                    <p>Preview not available. 
                                       <a href="{{ $portfolio->resume_url }}" target="_blank">Download {{ strtoupper($extension) }}</a>
                                    </p>
                                </iframe>
                            </div>
                            <p class="mt-2 text-muted small">
                                Preview powered by Google Docs Viewer.
                            </p>
                        @endif

                        <div class="mt-3">
                            <a href="{{ $portfolio->resume_url }}" target="_blank" class="btn btn-sm btn-success">
                                Download {{ strtoupper($extension) }}
                            </a>
                        </div>
                    </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete the only portfolio?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <p class="text-muted">No portfolio uploaded yet.</p>
            <a href="{{ route('admin.portfolios.create') }}" class="btn btn-primary">Upload Portfolio</a>
        </div>
    @endif
</div>
@endsection