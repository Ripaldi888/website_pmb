@extends('backend.headers.headers')


@section('content')





<section class="main-content">
    <div class="announcement container">
        <div class="title-announcement">Pengumuman</div>
        <div class="table-announcement">
            @if (isset($result))
            @if ($result->status == 'Tidak Lulus')
            <div class="title-exam">Maaf anda <span class="wrong">belum LULUS</span></div>
            @else
            <div class="title-exam">Selamat anda <span class="correct">LULUS</span></div>
            @endif
            <div class="result-exam-detail">
                <div class="total-question">Total Soal : <span>{{ $result->totalQuestion }}</span></div>
                <div class="total-correctAnswer">Total Benar : <span>{{ $result->correctAnswers }}</span></div>
                <div class="total-skor">Total Skor : <span>{{ $result->score }}</span></div>
            </div>

            @if ($result->status == 'Tidak Lulus')
            <div class="lanjut-regis mt-5">Mohon maaf anda belum lulus, silahkan ikut ujian ulang tahun depan </div>
            @else        
            <div class="lanjut-regis mt-5">Silahkan Lanjutkan Registrasi Ulang dengan mengisi data </div>
            <a href="#" class="btn btn-ikut-ujian mt-2">REGISTRASI ULANG</a>
            @endif
            @else
            <div class="title-exam">Anda belum ikut ujian!!</div>
            <div class="ujian">Ikuti Ujian Terlebih dahulu</div>
            <a href="{{ route('quiz') }}" class="btn btn-ikut-ujian mt-2">IKUT UJIAN</a>
            @endif
        </div>
    </div>
</section>


@endsection