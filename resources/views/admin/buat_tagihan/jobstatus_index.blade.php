@extends('layouts.dashboard.master')

@section('js')
    <script>
        $(document).ready(function() {
            var bar = document.querySelector(".progress-bar");
            var intervalId = window.setInterval(function() {
                @if (request('job_status_id') != '')
                    $.getJSON("{{ route('jobstatus.show', request('job_status_id')) }}",
                        function(data, textStatus, jqXHR) {
                            var progressPercent = data['progress_precentage'];
                            var progressNow = data['progress_now'];
                            var progressMax = data['progress_max'];
                            var isEnded = data['is_ended'];
                            var id = data['id'];
                            bar.style.width = progressPercent + "%";
                            bar.innerText = progressPercent + "%";
                            $("#progress-now" + id).text(progressNow);
                            $("#progress-max" + id).text(progressMax);
                            if (isEnded) {
                                window.location.href = "{{ route('jobstatus.index') }}";
                            }
                        }
                    );
                @endif
            }, 1000)

        });
    </script>
@endsection

@section('content')
    <style>
        .progress-bar {
            font-size: 12px;
        }
    </style>
    <section id="user">
        <div class="main">
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h5 class="m-0 font-weight-bold text-primary">{{ $title }}</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="{{ route('tagihan.create') }}" class="btn btn-primary">Tagihan SPP</a>
                                {{-- <a href="{{ route('tagihanlainstep.create', ['step' => 1]) }}"
                                    class="btn btn-info mx-3">Tagihan Biaya
                                    Lain</a> --}}
                            </div>
                            <div class="col-md-6">
                                {!! Form::open(['route' => $routePrefix . '.index', 'method' => 'GET', 'class' => 'd-flex']) !!}
                                <div class="input-group">
                                    <input name="search" type="text" class="form-control"
                                        value="{{ request('search') }}" placeholder="Cari Data" aria-label="Cari Data">
                                    <button class="btn btn-outline-primary bx bx-search" id="button-addon2"
                                        type="submit"></button>
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                        @if (request('job_status_id') != '')
                            <div class="progress mt-3" role="progressbar" aria-label="Example with label" aria-valuenow="0"
                                aria-valuemin="0" aria-valuemax="100" style="height: 20px">
                                <div class="progress-bar" style="width: 0%">0%</div>
                            </div>
                        @endif
                        <div class="table-responsive mt-3">
                            <table class="{{ config('app.table_style') }}">
                                <thead class="{{ config('app.thead_style') }}">
                                    <tr>
                                        <th>No</th>
                                        <th>Job Modul</th>
                                        <th>Progress</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Deskripsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($jobStatus as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if ($item->status == 'finished')
                                                    {{ getClassName($item->type) }}
                                                @else
                                                    <a
                                                        href="{{ route('jobstatus.index', ['job_status_id' => $item->id]) }}">
                                                        {{ getClassName($item->type) }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td><span
                                                    id="progress-now{{ $item->id }}">{{ $item->progress_now }}</span>
                                                / <span
                                                    id="progress-max{{ $item->id }}">{{ $item->progress_max }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $item->status == 'finished' ? 'success' : 'info' }}">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            <td>{{ $item->created_at->format('d-m-Y H:i:s') }}</td>
                                            <td>{{ json_encode($item->output) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">Data Tidak ada</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {!! $jobStatus->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
