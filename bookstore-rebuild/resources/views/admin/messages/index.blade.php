@extends('layouts.app')

@section('content')
<div class="card soft-card">
    <div class="card-body p-4">
        <h4 class="mb-3">Pesan Masuk ke Admin</h4>
        <div class="row g-3">
            @forelse($messages as $message)
                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-2">
                            <div>
                                <div class="fw-semibold">{{ $message->subject }}</div>
                                <div class="small text-secondary">{{ $message->name }} • {{ $message->email }}</div>
                            </div>
                            <div class="small text-secondary">{{ $message->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="mt-2">{{ $message->message }}</div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="text-secondary">Belum ada pesan masuk.</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $messages->links() }}</div>
    </div>
</div>
@endsection
