@if($logs->isEmpty())
    <div class="empty-state">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <div class="fw-semibold mb-1" style="font-size:1rem;color:#475569;">Belum ada aktivitas</div>
        <div style="font-size:0.85rem;">Belum ada aktivitas yang tercatat pada rentang waktu ini.</div>
    </div>
@else
    <div class="table-responsive">
        <table class="table track-table mb-0">
            <thead>
                <tr>
                    <th style="width:44px;">#</th>
                    <th>Staff</th>
                    <th>Aksi</th>
                    <th>Dokumen</th>
                    <th>Label / Identitas</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $index => $log)
                <tr>
