
@extends('layout.app')

@section('title', 'Kirim Email')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-envelope"></i> Kirim Email</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('email.send') }}" method="POST">
            @csrf
            <div class="form-group">
                <label><i class="fas fa-at"></i> Kepada (Email Tujuan)</label>
                <input type="email" name="to" class="form-control" value="{{ old('to') }}" placeholder="contoh@gmail.com" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-heading"></i> Subject</label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Masukkan subject email" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-comment-alt"></i> Pesan</label>
                <textarea name="message" class="form-control" rows="8" placeholder="Tulis pesan email di sini..." required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Kirim Email
            </button>
        </form>
    </div>
</div>
@endsection

