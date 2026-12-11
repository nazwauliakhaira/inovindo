@extends('layouts.app')

@section('title', 'Ruangan')

@section('content')

<div class="topbar">

    <div>

        <h1>
            <i class="bi bi-building me-2"></i>Manajemen Ruangan
        </h1>

        <p style="color:#8a9aa6">
            Kelola ruangan dan titik lokasi presensi.
        </p>

    </div>

    <a
        href="{{ route('ruangan.create') }}"
        class="btn"
    >
        + Tambah Ruangan
    </a>

</div>


<div class="card">

    <table>

        <thead>

            <tr>

                <th>
                    Ruangan
                </th>

                <th>
                    Kapasitas
                </th>

                <th>
                    Koordinat
                </th>

                <th>
                    Radius
                </th>

                <th>
                    Fasilitas
                </th>

                <th>
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($ruangan as $r)

                <tr>

                    <td>
                        <strong>
                            {{ $r->nama }}
                        </strong>

                        <br>

                        <small>
                            {{ $r->alamat }}
                        </small>
                    </td>

                    <td>
                        {{ $r->kapasitas }} orang
                    </td>

                    <td>
                        {{ $r->latitude }},
                        {{ $r->longitude }}
                    </td>

                    <td>
                        {{ $r->radius }} m
                    </td>

                    <td>
                        {{ $r->fasilitas }}
                    </td>

                    <td>

                        <a
                            href="{{ route(
                                'ruangan.edit',
                                $r
                            ) }}"
                            class="btn"
                        >
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="{{ route(
                                'ruangan.destroy',
                                $r
                            ) }}"
                            style="display:inline"
                            onsubmit="return confirm(
                                'Hapus ruangan?'
                            )"
                        >

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger"
                            >
                                Hapus
                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection