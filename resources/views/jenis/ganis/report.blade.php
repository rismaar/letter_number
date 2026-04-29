
@section('content')
<h1><b>DIREKTORAT PEMBINAAN TENAGA TEKNIS PERADILAN UMUM</b></h1>
    <table>
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Klasifikasi</th>
                <th>Tanggal</th>
                <th>Pemohon</th>
                <th>Tertanda</th>
                <th>Nomor Surat</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody align="center">
            @foreach ( $print as $gn )
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $gn->klasifikasi }}</td>
                <td>{{ $gn->tanggal }}</td>
                <td>{{ $gn->peminta }}</td>
                <td>{{ $gn->ttd }}</td>
                <td>{{ $gn->nomor }}</td>
                <td>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i></button>
                    <a href="" class="btn btn-danger"><i class="fa-solid fa-delete-left" style="color: #ffffff;"></i></a>
                </td>

            </tr>
            @endforeach
            
        </tbody>
    </table>
    </table>
@endsection