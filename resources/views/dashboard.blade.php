@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="topbar">

    <div>

        <h1>
            Halo, {{ $user->name }} 👋
        </h1>

        <p style="color:#8a9aa6">
            Pantau aktivitas dan performa peserta magang.
        </p>

    </div>

    <div class="user">
        {{ ucfirst($user->role) }}
    </div>

</div>


<div class="cards">

    <div class="card stat">

        <div>
            <div class="number">
                {{ $jumlahPeserta }}
            </div>

            <div class="label">
                Peserta Magang
            </div>
        </div>

        <div class="icon">
            👥
        </div>

    </div>


    <div class="card stat">

        <div>

            <div class="number">
                {{ $hadirHariIni }}
            </div>

            <div class="label">
                Hadir Hari Ini
            </div>

        </div>

        <div class="icon">
            ✓
        </div>

    </div>


    <div class="card stat">

        <div>

            <div class="number">
                {{ $jumlahRuangan }}
            </div>

            <div class="label">
                Ruangan
            </div>

        </div>

        <div class="icon">
            🏢
        </div>

    </div>


    <div class="card stat">

        <div>

            <div class="number">
                {{ now()->format('d') }}
            </div>

            <div class="label">
                {{ now()->format('F Y') }}
            </div>

        </div>

        <div class="icon">
            📅
        </div>

    </div>

</div>


<div class="grid">

    <div class="card">

        <h2>
            🏆 Top Performer
        </h2>

        @foreach($topPerformers as $item)

            <div class="person">

                <div class="avatar">
                    {{ strtoupper(substr($item->peserta->nama ?? '?',0,1)) }}
                </div>

                <div class="person-info">

                    <strong>
                        {{ $item->peserta->nama }}
                    </strong>

                    <small>
                        Ranking #{{ $item->ranking ?? '-' }}
                    </small>

                </div>

                <div class="score">
                    {{ number_format($item->skor_total,1) }}
                </div>

            </div>

        @endforeach

    </div>


    <div class="card">

        <h2>
            📉 Bottom Performer
        </h2>

        @foreach($bottomPerformers as $item)

            <div class="person">

                <div class="avatar">
                    {{ strtoupper(substr($item->peserta->nama ?? '?',0,1)) }}
                </div>

                <div class="person-info">

                    <strong>
                        {{ $item->peserta->nama }}
                    </strong>

                    <small>
                        Perlu peningkatan
                    </small>

                </div>

                <div class="score">
                    {{ number_format($item->skor_total,1) }}
                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection