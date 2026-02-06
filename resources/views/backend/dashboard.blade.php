@extends('backend.headers.headers')


@section('content')
    {{-- @dd($resultQuiz->lulus)     --}}
    <section class="main-content">
        <div class="announcement container">
            <div class="title-announcement">Pengumuman</div>
            <div class="table-announcement">
                <table class="table-responsive table-bordered">
                    <thead>
                        <tr>
                            <th class="th">No</th>
                            <th class="th">Tanggal</th>
                            <th class="th th-info">Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>12-02-2025</td>
                            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum magnam a consequuntur
                                optio, odio doloremque ipsum itaque asperiores consectetur illo!</td>
                        </tr>
                        @if (isset($resultQuiz))
                        @else
                            <tr>
                                <td>1</td>
                                <td>12-02-2025</td>
                                <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum magnam a consequuntur
                                    optio, odio doloremque ipsum itaque asperiores consectetur illo! <a
                                        href="{{ route('ready.exam') }}">Link Ujian</a></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
