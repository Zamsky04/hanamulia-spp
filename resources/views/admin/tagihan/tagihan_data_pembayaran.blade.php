<div class="card mt-2">
    <div class="card-header pb-0">
        <h5 class="">DATA PEMBAYARAN</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="{{ config('app.thead_style') }}">
                <tr>
                    <th>TANGGAL</th>
                    <th>METODE</th>
                    <th class="text-end">JUMLAH</th>
                    <th>#</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tagihan->pembayaran as $item)
                    <tr>
                        <td>{{ $item->tanggal_bayar->translatedFormat('d/m/Y') }}</td>
                        <td>{{ $item->metode_pembayaran }}</td>
                        <td class="text-end">{{ formatRupiah($item->jumlah_bayar) }}</td>
                        <td>
                            {!! Form::open([
                                'route' => ['pembayaran.destroy', $item->id],
                                'method' => 'DELETE',
                                'class' => 'delete-form',
                                'id' => 'delete-form-' . $item->id,
                            ]) !!}
                            {!! Form::button('<i class="fa fa-trash"></i>', [
                                'class' => 'btn btn-sm delete-btn',
                                'data-id' => $item->id,
                                'type' => 'submit', // Ensure it's treated like a button
                                'style' => 'border-radius: .25rem; padding: .25rem .5rem;',
                            ]) !!}
                            <a href="{{ route('kwitansipembayaran.show', $item->id) }}" target="blank"><i
                                    class="fa fa-print"></i></a>
                            {!! Form::close() !!}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Data Belum Ada</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total Pembayaran</td>
                    <td class="text-end">{{ formatRupiah($tagihan->total_pembayaran) }}</td>
                    <td>&nbsp;</td>
                </tr>
            </tfoot>
        </table>
        <h5>Status Pembayaran : {{ strtoupper($tagihan->status) }}</h5>
    </div>
</div>
