@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')

<div class="topbar">

    <div>

        <h1>
            🏆 Leaderboard Absensi
        </h1>

        <p style="color:#8a9aa6">
            Ranking kedisiplinan peserta magang.
        </p>

    </div>

</div>


<div class="card">

    <table>

        <thead>

            <tr>

                <th>
                    Rank
                </th>

                <th>
                    Peserta
                </th>

                <th>
                    Hadir
                </th>

                <th>
                    Telat
                </th>

                <th>
                    Alpha
                </th>

                <th>
                    Skor
                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($leaderboard as $item)

                <tr>

                    <td>

                        @if($loop->iteration === 1)
                            🥇
                        @elseif($loop->iteration === 2)
                            🥈
                        @elseif($loop->iteration === 3)
                            🥉
                        @else
                            #{{ $loop->iteration }}
                        @endif

                    </td>

                    <td>
                        <strong>
                            {{ $item->peserta->nama }}
                        </strong>
                    </td>

                    <td>
                        {{ $item->total_hadir }}
                    </td>

                    <td>
                        {{ $item->total_telat }}
                    </td>

                    <td>
                        {{ $item->total_alpha }}
                    </td>

                    <td>

                        <strong
                            style="color:#4c9b72"
                        >
                            {{ number_format(
                                $item->skor_kehadiran,
                                1
                            ) }}
                        </strong>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6">
                        Belum ada data leaderboard.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection