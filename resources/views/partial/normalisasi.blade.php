<div class="row">
    <div class="col-sm-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3 fw-semibold text-center text-pink">Hasil Ranking Sepeda Listrik</h5>
                <table class='table table-bordered table-hover align-middle'>
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width: 10%;">Ranking</th>
                            <th>Nama Sepeda</th>
                            <th>Type Sepeda</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ranking as $index => $row)
                            <tr>
                                <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                <td class="text-center">
                                    {{ $row[3] }}
                                </td>
                                <td class="text-center">
                                    {{ $row[0] }}
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-primary show-detail"
                                        data-keterangan="{{ $row[0] }}"
                                        data-alternatif="{{ $row[2] }}">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                        @if(count($ranking) == 0)
                            <tr>
                                <td colspan="2" class="text-center text-muted">Belum ada data ranking.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <div class="text-end small text-muted mt-2">
                    Klik nama sepeda untuk melihat detail
                </div>
            </div>
        </div>
    </div>
</div>
