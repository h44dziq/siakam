@props([
    'reports',
    'showAge' => false,
    'showReporter' => true,
    'emptyTitle' => 'Belum ada laporan',
    'emptyText' => null,
])

@if ($reports->isEmpty())
    <x-empty-state :title="$emptyTitle" :text="$emptyText" icon="inbox" />
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Laporan</th>
                    @if ($showReporter)<th class="d-none d-md-table-cell">Pelapor</th>@endif
                    <th>Lokasi</th>
                    <th class="d-none d-md-table-cell">Tanggal</th>
                    @if ($showAge)<th class="d-none d-md-table-cell">Usia</th>@endif
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td>
                            <span class="cell-title">{{ $report->category->name }}</span>
                            <span class="cell-sub"><span class="id-pill">#{{ $report->id }}</span></span>
                        </td>
                        @if ($showReporter)
                            <td class="d-none d-md-table-cell">
                                <span class="cell-title">{{ $report->user->name }}</span>
                                <span class="cell-sub">{{ $report->user->nim ?: $report->user->email }}</span>
                            </td>
                        @endif
                        <td>
                            <span class="cell-title">{{ $report->room->name }}</span>
                            <span class="cell-sub">{{ $report->room->building->name }}@if ($report->room->floor) · Lantai {{ $report->room->floor }}@endif</span>
                        </td>
                        <td class="d-none d-md-table-cell nowrap">{{ $report->created_at->translatedFormat('d M Y') }}</td>
                        @if ($showAge)
                            <td class="d-none d-md-table-cell nowrap">{{ $report->daysOpen() }} hari</td>
                        @endif
                        <td><x-status-badge :status="$report->status" /></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-ghost" href="{{ route('laporan.show', $report) }}">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@if (! $reports->isEmpty() && method_exists($reports, 'links'))
    <div class="mt-3">{{ $reports->links() }}</div>
@endif
