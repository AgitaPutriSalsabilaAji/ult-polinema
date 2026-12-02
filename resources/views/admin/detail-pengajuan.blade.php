@extends('adminlte::page')

@section('title', 'Detail Pengajuan Pelayanan')

@section('content_header')
    <div class="detail-page-heading">
        <h1 class="admin-page-title mb-0">Data Pengajuan Pelayanan</h1>
    </div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const textarea = document.getElementById('admin-chat-message');
    if (textarea) {
        const resizeTextarea = function () {
            textarea.style.height = '34px';
            textarea.style.height = Math.min(textarea.scrollHeight, 140) + 'px';
        };

        textarea.addEventListener('input', resizeTextarea);
        resizeTextarea();
    }

    const attachmentInput = document.getElementById('admin-chat-attachment');
    const attachmentPreview = document.getElementById('admin-chat-attachment-preview');
    const attachmentName = document.querySelector('[data-chat-attachment-name]');
    const attachmentDetails = document.querySelector('[data-chat-attachment-details]');
    const attachmentInfoButton = document.querySelector('[data-chat-attachment-open]');
    const removeAttachmentButton = document.querySelector('[data-chat-attachment-remove]');
    const previewModalTitle = document.getElementById('admin-chat-attachment-modal-title');
    const previewModalContent = document.querySelector('[data-chat-attachment-modal-content]');

    if (!attachmentInput || !attachmentPreview || !attachmentName || !attachmentDetails
        || !attachmentInfoButton || !removeAttachmentButton || !previewModalTitle || !previewModalContent) {
        return;
    }

    let previewObjectUrl = null;

    const clearAttachmentPreview = function (resetInput) {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }

        if (resetInput) {
            attachmentInput.value = '';
        }

        attachmentName.textContent = '';
        attachmentDetails.textContent = '';
        attachmentPreview.classList.add('d-none');
    };

    attachmentInput.addEventListener('change', function () {
        const file = attachmentInput.files && attachmentInput.files[0];
        clearAttachmentPreview(false);

        if (!file) {
            return;
        }

        previewObjectUrl = URL.createObjectURL(file);
        const extension = file.name.includes('.')
            ? file.name.split('.').pop().toLowerCase()
            : '';
        const mimeTypeByExtension = {
            pdf: 'application/pdf',
            jpg: 'image/jpeg',
            jpeg: 'image/jpeg',
            png: 'image/png',
            doc: 'application/msword',
            docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        };
        const fileType = file.type || mimeTypeByExtension[extension] || 'application/octet-stream';
        const fileSize = file.size < 1024 * 1024
            ? `${(file.size / 1024).toFixed(1)} KB`
            : `${(file.size / (1024 * 1024)).toFixed(2)} MB`;
        attachmentName.textContent = file.name;
        attachmentDetails.textContent = `${fileType} · ${fileSize}`;
        attachmentInfoButton.dataset.fileType = fileType;
        attachmentInfoButton.dataset.fileExtension = extension;
        attachmentInfoButton.dataset.fileName = file.name;

        attachmentPreview.classList.remove('d-none');
    });

    attachmentInfoButton.addEventListener('click', function () {
        const fileType = attachmentInfoButton.dataset.fileType;
        const fileExtension = attachmentInfoButton.dataset.fileExtension;
        const fileName = attachmentInfoButton.dataset.fileName;
        previewModalTitle.textContent = `Pratinjau: ${fileName}`;
        previewModalContent.replaceChildren();

        if (fileType === 'application/pdf' || fileExtension === 'pdf') {
            const pdfPreview = document.createElement('iframe');
            pdfPreview.className = 'detail-chat-preview-pdf';
            pdfPreview.src = previewObjectUrl;
            pdfPreview.title = `Pratinjau ${fileName}`;
            previewModalContent.append(pdfPreview);
        } else if (['image/jpeg', 'image/png'].includes(fileType) || ['jpg', 'jpeg', 'png'].includes(fileExtension)) {
            const imagePreview = document.createElement('img');
            imagePreview.className = 'detail-chat-preview-image';
            imagePreview.src = previewObjectUrl;
            imagePreview.alt = `Pratinjau ${fileName}`;
            previewModalContent.append(imagePreview);
        } else {
            const documentMessage = document.createElement('p');
            documentMessage.className = 'mb-2 text-muted';
            documentMessage.textContent = 'Pratinjau inline tidak tersedia untuk format ini. Unduh file untuk memeriksanya.';

            const downloadLink = document.createElement('a');
            downloadLink.className = 'btn btn-outline-primary';
            downloadLink.href = previewObjectUrl;
            downloadLink.download = fileName;
            downloadLink.textContent = 'Unduh lampiran';
            previewModalContent.append(documentMessage, downloadLink);
        }
    });

    removeAttachmentButton.addEventListener('click', function () {
        clearAttachmentPreview(true);
    });
});
</script>
@stop

@section('content')
    <div class="detail-pengajuan-page">
        @if (session('success'))
            <div class="alert alert-success detail-alert" role="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger detail-alert" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="detail-status-bar" aria-label="Status dan tindakan pengajuan">
            @include('admin.partials.status-badge', ['status' => $pengajuan->status])
            <div class="detail-status-actions">
                @if (auth('admin')->user()?->peran === 'admin_unit' && $pengajuan->status === 'diproses')
                    <form method="POST" action="{{ route('admin.pengajuan.tolak', $pengajuan) }}">
                        @csrf
                        <button class="detail-action-button detail-action-button--reject" type="submit">
                            Tolak Pengajuan
                        </button>
                    </form>
                @endif
                @if (auth('admin')->user()?->peran === 'admin_unit' && $pengajuan->status === 'diproses')
                    <form method="POST" action="{{ route('admin.pengajuan.selesai', $pengajuan) }}">
                        @csrf
                        <button class="detail-action-button detail-action-button--complete" type="submit">
                            Tandai Selesai
                        </button>
                    </form>
                @endif
            </div>
        </section>

        <div class="row g-3 detail-main-layout">
            <div class="col-xl-8 detail-main-content">
                <section class="detail-card detail-request-card">
                    <div class="detail-card-heading">
                        <h2>Detail Permohonan Layanan</h2>
                    </div>
                    <div class="detail-request-grid">
                        <div class="detail-field">
                            <span>Nomor E-Tiket</span>
                            <strong class="text-primary">{{ $pengajuan->nomor_tiket }}</strong>
                        </div>
                        <div class="detail-field detail-field-wide">
                            <span>Subjek Pengajuan</span>
                            <strong>{{ $pengajuan->subjek ?: '-' }}</strong>
                        </div>
                    </div>
                    <div class="detail-description">
                        <span>Deskripsi Permohonan</span>
                        <p>{{ $pengajuan->deskripsi ?: '-' }}</p>
                    </div>
                    <div class="detail-attachments">
                        <span>Berkas Lampiran Pendukung</span>
                        @forelse ($dokumenPengajuan as $dokumen)
                            <div class="detail-document">
                                <i class="bi bi-file-earmark-text detail-document-icon" aria-hidden="true"></i>
                                <div class="detail-document-info">
                                    <strong>{{ $dokumen->nama_file }}</strong>
                                    <span>PDF Document · {{ number_format(((int) $dokumen->ukuran_file) / 1024 / 1024, 2) }} MB</span>
                                </div>
                                <a class="btn btn-sm btn-outline-primary" href="{{ asset('storage/' . ltrim($dokumen->path_file, '/')) }}" target="_blank" rel="noopener">
                                    <i class="bi bi-download" aria-hidden="true"></i> Unduh
                                </a>
                            </div>
                        @empty
                            <div class="detail-empty-document">
                                <i class="bi bi-paperclip" aria-hidden="true"></i>
                                <span>Tidak ada dokumen pendukung yang dilampirkan.</span>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="detail-card detail-conversation-card {{ auth('admin')->user()?->peran === 'admin_ult' ? 'detail-conversation-card--admin-ult' : '' }}" id="komunikasi">
                    <div class="detail-card-heading detail-conversation-heading">
                        <div>
                            <h2>Komunikasi Pengajuan</h2>
                        </div>
                        <span class="detail-muted-label">Ruang komunikasi</span>
                    </div>
                    <p class="detail-helper-text">Komunikasi langsung dengan pemohon terkait pengajuan layanan ini.</p>
                    @if ($pesanPengajuan->isEmpty())
                        <div class="detail-chat-empty">
                            <i class="bi bi-chat-dots" aria-hidden="true"></i>
                            <strong>Belum ada percakapan</strong>
                            <span>Riwayat komunikasi dengan pemohon akan tampil di area ini.</span>
                        </div>
                    @else
                        <div class="detail-chat-history">
                            @foreach ($pesanPengajuan as $pesan)
                                <div class="detail-chat-message {{ strtolower($pesan->pengirim_tipe ?? '') === 'admin' ? 'detail-chat-message--outgoing' : 'detail-chat-message--incoming' }}">
                                    <div class="detail-chat-message-meta">
                                        <strong>{{ strtolower($pesan->pengirim_tipe ?? '') === 'admin' ? 'Petugas Unit' : 'Pemohon' }}</strong>
                                        <span>{{ $pesan->dibuat_pada ? \Carbon\Carbon::parse($pesan->dibuat_pada)->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }}</span>
                                    </div>
                                    @if(filled($pesan->pesan))
                                        <p>{{ $pesan->pesan }}</p>
                                    @endif
                                    @if(!empty($pesan->lampiran))
                                        <a class="detail-chat-attachment" href="{{ route('pengajuan.pesan.lampiran.view', ['nomorTiket' => $pengajuan->nomor_tiket, 'pesanId' => $pesan->id]) }}" target="_blank" rel="noopener">
                                            <i class="bi bi-paperclip" aria-hidden="true"></i>
                                            {{ basename($pesan->lampiran) }}
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if (auth('admin')->user()?->peran === 'admin_unit' && $pengajuan->status === 'diproses')
                        <form class="detail-chat-compose" method="POST" action="{{ route('admin.pengajuan.pesan.store', $pengajuan) }}" enctype="multipart/form-data">
                            @csrf
                            <textarea id="admin-chat-message" name="pesan" class="form-control" rows="1" maxlength="5000" placeholder="Tulis pesan kepada pemohon..."></textarea>
                            <div id="admin-chat-attachment-preview" class="detail-chat-attachment-preview d-none" aria-live="polite">
                                <button type="button" class="detail-chat-attachment-preview__open" data-chat-attachment-open data-bs-toggle="modal" data-bs-target="#admin-chat-attachment-modal" aria-label="Buka pratinjau lampiran">
                                    <strong data-chat-attachment-name></strong>
                                    <span data-chat-attachment-details></span>
                                </button>
                                <button type="button" class="detail-chat-attachment-preview__remove" data-chat-attachment-remove title="Hapus lampiran" aria-label="Hapus lampiran">
                                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="detail-chat-compose__actions">
                                <div class="detail-chat-compose__attachment-group">
                                    <label class="btn detail-chat-attach" for="admin-chat-attachment" title="Lampirkan file">
                                        <i class="bi bi-paperclip" aria-hidden="true"></i>
                                        <span>Lampirkan File</span>
                                    </label>
                                    <input id="admin-chat-attachment" class="d-none" type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    <small class="detail-chat-file-types">PDF, JPG, PNG, DOC, DOCX; maks. 5 MB.</small>
                                </div>
                                <button type="submit" class="btn btn-primary detail-chat-send">
                                    <i class="bi bi-send" aria-hidden="true"></i> Kirim Pesan
                                </button>
                            </div>
                            <div class="modal fade" id="admin-chat-attachment-modal" tabindex="-1" aria-labelledby="admin-chat-attachment-modal-title" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="admin-chat-attachment-modal-title">Pratinjau lampiran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body" data-chat-attachment-modal-content></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @elseif (auth('admin')->user()?->peran !== 'admin_ult')
                        <div class="detail-chat-compose detail-chat-compose--readonly" aria-label="Percakapan hanya dapat dibaca">
                            <input type="text" class="form-control" placeholder="Percakapan hanya dapat dibaca" disabled>
                        </div>
                    @endif
                    @if (auth('admin')->user()?->peran !== 'admin_ult' && $pengajuan->isTerminal())
                        <small class="detail-chat-note">Tiket terminal. Riwayat komunikasi hanya dapat dibaca.</small>
                    @endif
                </section>
            </div>

            <div class="col-xl-4 detail-sidebar-column">
                <section class="detail-card detail-applicant-card">
                    <div class="detail-card-heading">
                        <h2>Informasi Pemohon</h2>
                    </div>
                    <div class="detail-applicant-summary">
                        <span class="detail-applicant-avatar">{{ strtoupper(substr($pemohon->nama_lengkap ?? 'P', 0, 1)) }}</span>
                        <div>
                            <strong>{{ $pemohon->nama_lengkap ?? 'Pemohon #' . $pengajuan->id_pengguna }}</strong>
                            <span>Pemohon layanan</span>
                        </div>
                    </div>
                    <dl class="detail-definition-list">
                        <div><dt>NIM / NIP / NIK</dt><dd>{{ $pemohon->nim_nip ?? '-' }}</dd></div>
                        <div><dt>Nomor WhatsApp</dt><dd>{{ $pemohon->nomor_telepon ?? '-' }}</dd></div>
                        <div><dt>Email</dt><dd class="detail-breakable">{{ $pemohon->email ?? '-' }}</dd></div>
                        <div><dt>Tanggal Pengajuan</dt><dd>{{ $pengajuan->dibuat_pada?->timezone('Asia/Jakarta')->format('d F Y, H:i') ?? '-' }}</dd></div>
                    </dl>
                </section>

                <section class="detail-card detail-service-card">
                    <div class="detail-card-heading">
                        <h2>Informasi Layanan</h2>
                    </div>
                    <dl class="detail-definition-list">
                        <div><dt>Nama Layanan</dt><dd>{{ $pengajuan->layanan?->nama_layanan ?? '-' }}</dd></div>
                        <div><dt>Unit Penyelenggara</dt><dd>{{ $pengajuan->layanan?->unit?->nama_unit ?? $pengajuan->unit?->nama_unit ?? '-' }}</dd></div>
                        <div><dt>Estimasi Selesai</dt><dd>{{ $pengajuan->layanan?->estimasi_waktu ?? '-' }}</dd></div>
                    </dl>
                </section>
            </div>
        </div>

        <section class="detail-card detail-history-card">
            <div class="detail-card-heading"><h2>Riwayat Disposisi & Status</h2></div>
            <div class="table-responsive">
                <table class="table detail-history-table align-middle mb-0">
                    <thead><tr><th>Tanggal</th><th>Aktivitas</th><th>Unit / Admin</th><th>Status</th><th>Catatan</th></tr></thead>
                    <tbody>
                        @forelse ($pengajuan->riwayat->sortByDesc('dibuat_pada') as $item)
                            <tr>
                                <td>{{ $item->dibuat_pada?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td>
                                <td><strong>{{ $item->judul_status }}</strong><small>{{ $item->nama_aktor }}</small></td>
                                <td>{{ $pengajuan->unit?->nama_unit ?? '-' }}</td>
                                <td>@include('admin.partials.status-badge', ['status' => $item->status_baru])</td>
                                <td>{{ $item->deskripsi ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat status.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@stop

@section('css')
<style>
    .detail-pengajuan-page { --detail-border: #e2e8f0; --detail-muted: #64748b; color: #172033; font-family: var(--admin-font-family); font-size: var(--admin-font-size-primary); }
    .detail-page-heading { display: flex; align-items: center; min-height: 31px; }
    .detail-alert { border-radius: 8px; }
    .detail-status-bar { display: flex; width: 100%; align-items: center; justify-content: space-between; gap: 1rem; min-height: 42px; margin-bottom: 8px; padding: 6px 9px; border: 1px solid #e5e9ef; border-radius: 8px; background: #fff; box-shadow: 0 2px 6px rgba(15, 23, 42, .025); }
    .detail-status-actions { display: flex; align-items: center; justify-content: flex-end; gap: 6px; }
    .detail-status-actions form { margin: 0; }
    .detail-action-button { min-width: 77px; height: 24px; padding: 3px 9px; border: 1px solid transparent; border-radius: 5px; font-family: inherit; font-size: var(--admin-font-size-primary); font-weight: 600; line-height: 1; white-space: nowrap; }
    .detail-action-button--reject { border-color: #f1aeb5; background: #fff5f5; color: #c03d4d; }
    .detail-action-button--reject:hover { background: #ffe4e6; }
    .detail-action-button--complete { border-color: #92d3c4; background: #e9f8f3; color: #087c68; }
    .detail-action-button--complete:hover { background: #d3f1e7; }
    .detail-main-layout { align-items: flex-start; }
    .detail-main-content, .detail-sidebar-column { min-width: 0; }
    .detail-card { margin-bottom: 14px; padding: 14px; border: 1px solid var(--detail-border); border-radius: 8px; background: #fff; box-shadow: 0 2px 6px rgba(15, 23, 42, .025); }
    .detail-card-heading { display: flex; align-items: center; gap: 5px; margin-bottom: 13px; }
    .detail-card-heading h2 { margin: 0; color: #172033; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-request-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px 25px; }
    .detail-field { min-width: 0; }
    .detail-field-wide { grid-column: 1 / -1; }
    .detail-field span, .detail-description > span, .detail-definition-list dt { display: block; margin-bottom: 4px; color: #94a3b8; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-field strong, .detail-definition-list dd { color: #27344a; font-size: var(--admin-font-size-primary); font-weight: 400; }
    .detail-description { margin-top: 14px; }
    .detail-description p { min-height: 54px; margin: 0; padding: 9px 10px; border: 1px solid var(--detail-border); border-radius: 6px; background: #f8fafc; color: #475569; font-size: var(--admin-font-size-secondary); font-weight: 400; line-height: 1.45; white-space: pre-wrap; }
    .detail-attachments { margin-top: 14px; }
    .detail-attachments > span { display: block; margin-bottom: 4px; color: #94a3b8; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-document { display: flex; align-items: center; gap: 10px; margin-top: 8px; padding: 9px 10px; border: 1px solid var(--detail-border); border-radius: 7px; background: #f8fafc; }
    .detail-document-icon { color: #d65b77; font-size: 1.05rem; }
    .detail-document-info { display: flex; min-width: 0; flex: 1; flex-direction: column; gap: 2px; }
    .detail-document-info strong { overflow: hidden; color: #334155; font-size: var(--admin-font-size-primary); font-weight: 400; text-overflow: ellipsis; white-space: nowrap; }
    .detail-document-info span { color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-document .btn { padding: .2rem .5rem; border-color: #dbe3ee; background: #fff; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-empty-document { display: flex; align-items: center; gap: 8px; color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-applicant-summary { display: flex; align-items: center; gap: 10px; margin-bottom: 17px; }
    .detail-applicant-avatar { display: grid; width: 35px; height: 35px; place-items: center; border-radius: 50%; background: #e7eefb; color: #2759a4; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-applicant-summary div { display: flex; flex-direction: column; gap: 2px; }
    .detail-applicant-summary strong { color: #27344a; font-size: var(--admin-font-size-primary); font-weight: 400; }
    .detail-applicant-summary span { color: #168b70; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-definition-list { margin: 0; }
    .detail-definition-list > div { padding: 9px 0; border-top: 1px solid #eef2f6; }
    .detail-definition-list > div:first-child { padding-top: 0; border-top: 0; }
    .detail-definition-list dt, .detail-definition-list dd { margin: 0; }
    .detail-definition-list dd { line-height: 1.4; }
    .detail-breakable { overflow-wrap: anywhere; }
    .detail-service-card .detail-definition-list > div:last-child { padding-bottom: 0; }
    .detail-conversation-heading { justify-content: space-between; }
    .detail-conversation-heading > div { display: flex; align-items: center; gap: 6px; }
    .detail-muted-label { color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-helper-text { margin: -7px 0 13px; color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-chat-empty { display: flex; min-height: 115px; align-items: center; justify-content: center; flex-direction: column; gap: 5px; color: #94a3b8; text-align: center; }
    .detail-chat-empty i { color: #cbd5e1; font-size: 1.7rem; }
    .detail-chat-empty strong { color: #64748b; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-chat-empty span { font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-chat-history { display: flex; max-height: 260px; overflow-y: auto; flex-direction: column; gap: 9px; padding: 12px 0; }
    .detail-conversation-card--admin-ult .detail-chat-history { max-height: 330px; }
    .detail-chat-message { max-width: 82%; padding: 9px 11px; border-radius: 8px; }
    .detail-chat-message--incoming { align-self: flex-start; background: #f1f5f9; }
    .detail-chat-message--outgoing { align-self: flex-end; background: #e0f2fe; }
    .detail-chat-message-meta { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 4px; color: #64748b; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-chat-message-meta strong { color: #315a91; }
    .detail-chat-message p { margin: 0; color: #475569; font-size: var(--admin-font-size-secondary); font-weight: 400; line-height: 1.45; white-space: pre-wrap; }
    .detail-chat-compose { display: flex; align-items: stretch; gap: 8px; padding-top: 11px; border-top: 1px solid #edf1f5; }
    .detail-chat-compose:not(.detail-chat-compose--readonly) { flex-direction: column; }
    .detail-chat-compose textarea { width: 100%; min-width: 0; flex: 0 0 auto; min-height: 34px; height: 34px; max-height: 140px; resize: none; overflow-y: auto; background: #f8fafc; font-size: var(--admin-font-size-primary); font-weight: 400; line-height: 1.45; }
    .detail-chat-compose .btn { min-width: 92px; align-self: stretch; font-size: var(--admin-font-size-primary); font-weight: 600; }
    .detail-chat-compose__actions { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .detail-chat-compose__actions .btn { height: 34px; align-self: center; }
    .detail-chat-compose .detail-chat-send { min-width: 124px; }
    .detail-chat-compose__attachment-group { display: flex; min-width: 0; align-items: center; flex-wrap: wrap; gap: 4px 8px; }
    .detail-chat-compose .detail-chat-attach { display: inline-flex; min-width: 0; width: auto; padding: 0 10px; align-items: center; justify-content: center; gap: 7px; border: 1px solid #dbe3ee; background: #fff; color: #64748b; cursor: pointer; white-space: nowrap; }
    .detail-chat-file-types { color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-chat-attachment-preview { position: relative; min-width: 0; padding: 9px 40px 9px 10px; border: 1px solid #dbe3ee; border-radius: 6px; background: #f8fafc; }
    .detail-chat-attachment-preview__open { display: flex; min-width: 0; flex: 1; flex-direction: column; align-items: flex-start; padding: 0; border: 0; background: transparent; color: #334155; text-align: left; }
    .detail-chat-attachment-preview__open strong { max-width: 100%; overflow: hidden; font-size: var(--admin-font-size-primary); font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
    .detail-chat-attachment-preview__open span { color: #94a3b8; font-size: var(--admin-font-size-secondary); }
    .detail-chat-attachment-preview__remove { position: absolute; top: 7px; right: 7px; display: grid; width: 26px; height: 26px; padding: 0; place-items: center; border: 1px solid #dbe3ee; border-radius: 4px; background: #fff; color: #64748b; }
    .detail-chat-preview-pdf { width: 100%; height: 70vh; border: 0; }
    .detail-chat-preview-image { display: block; max-width: 100%; max-height: 70vh; margin: 0 auto; object-fit: contain; }
    .detail-chat-compose--readonly { align-items: center; }
    .detail-chat-compose--readonly .form-control { width: 100%; }
    .detail-chat-attachment { display: inline-flex; align-items: center; gap: 5px; margin-top: 6px; color: #2563eb; font-size: var(--admin-font-size-secondary); }
    .detail-chat-note { display: block; margin-top: 8px; color: #a0aec0; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    .detail-history-card { width: 100%; padding: 0; overflow: hidden; }
    .detail-history-card .detail-card-heading { margin: 0; padding: 15px 17px; border-bottom: 1px solid var(--detail-border); }
    .detail-history-table { font-size: var(--admin-font-size-primary); }
    .detail-history-table th { padding: 10px 15px; color: #94a3b8; background: #f8fafc; font-size: var(--admin-font-size-primary); font-weight: 600; white-space: nowrap; }
    .detail-history-table td { padding: 11px 15px; color: #475569; font-size: var(--admin-font-size-primary); font-weight: 400; }
    .detail-history-table td strong, .detail-history-table td small { display: block; }
    .detail-history-table td small { margin-top: 3px; color: #94a3b8; font-size: var(--admin-font-size-secondary); font-weight: 400; }
    @media (min-width: 1200px) {
        .detail-main-layout > .detail-main-content { flex: 0 0 68%; max-width: 68%; }
        .detail-main-layout > .detail-sidebar-column { position: sticky; top: 16px; flex: 0 0 32%; max-width: 32%; align-self: flex-start; min-width: 0; }
    }
    .ticket-status-badge { display: inline-flex; align-items: center; justify-content: center; padding: 4px 8px; border-radius: 5px; font-size: 12px; font-weight: 700; line-height: 1.2; text-transform: uppercase; white-space: nowrap; }
    .ticket-status-badge--baru { color: #1d4ed8; background: #dbeafe; }
    .ticket-status-badge--didisposisikan { color: #7e22ce; background: #f3e8ff; }
    .ticket-status-badge--diproses { color: #a16207; background: #fef3c7; }
    .ticket-status-badge--selesai { color: #047857; background: #d1fae5; }
    .ticket-status-badge--ditolak { color: #be123c; background: #ffe4e6; }
    .ticket-status-badge--default { color: #475569; background: #e2e8f0; }
    @media (max-width: 767.98px) {
        .detail-page-heading { align-items: flex-start; flex-direction: column; }
        .detail-status-bar { align-items: flex-start; flex-direction: column; }
        .detail-status-actions { width: 100%; flex-wrap: wrap; justify-content: flex-start; }
        .detail-request-grid { grid-template-columns: 1fr; }
        .detail-field-wide { grid-column: auto; }
        .detail-chat-compose { align-items: stretch; }
        .detail-chat-compose textarea { min-width: 0; flex: 0 0 auto; }
        .detail-chat-compose__actions .detail-chat-send { width: auto; flex: 0 0 auto; }
        .detail-sidebar-column { position: static; }
    }
</style>
@stop
