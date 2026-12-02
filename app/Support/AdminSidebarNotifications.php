<?php

namespace App\Support;

use App\Models\Admin;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminSidebarNotifications
{
    /**
     * @var array<int, Collection<int, int>>
     */
    private array $unreadApplicationIdsByAdmin = [];

    /**
     * @return array{masuk: int, diproses: int}
     */
    public function countsFor(Admin $admin): array
    {
        $applications = DB::table('pengajuan');

        if ($admin->peran === 'admin_unit') {
            $applications->where('id_unit', $admin->id_unit);
        }

        if ($admin->peran === 'admin_ult') {
            $incomingApplications = (clone $applications)
                ->whereIn('status', ['baru', 'diajukan']);

            if (Schema::hasTable('disposisi_pengajuan')) {
                $incomingApplications->whereNotExists(function ($query): void {
                    $query->select(DB::raw(1))
                        ->from('disposisi_pengajuan')
                        ->whereColumn('disposisi_pengajuan.id_pengajuan', 'pengajuan.id')
                        ->where('status_disposisi', 'dikirim');
                });
            }

            $incomingCount = $incomingApplications->count();
        } else {
            $incomingCount = (clone $applications)
                ->where('status', 'didisposisikan')
                ->count();
        }

        $inProgressCount = (clone $applications)
            ->where('status', 'diproses')
            ->count();

        return [
            'masuk' => $incomingCount,
            'diproses' => $inProgressCount,
        ];
    }

    /**
     * @return Collection<int, int>
     */
    public function unreadApplicationIds(Admin $admin): Collection
    {
        if (! array_key_exists($admin->id, $this->unreadApplicationIdsByAdmin)) {
            $this->unreadApplicationIdsByAdmin[$admin->id] = $this->findUnreadApplicationIds($admin);
        }

        return $this->unreadApplicationIdsByAdmin[$admin->id];
    }

    /**
     * @return Collection<int, int>
     */
    private function findUnreadApplicationIds(Admin $admin): Collection
    {
        if (! Schema::hasTable('pesan_pengajuan')
            || ! Schema::hasTable('pesan_pengajuan_baca')) {
            return collect();
        }

        $applications = DB::table('pengajuan')
            ->whereIn('status', $admin->peran === 'admin_ult'
                ? ['didisposisikan', 'diproses']
                : ['diproses']);

        if ($admin->peran === 'admin_unit') {
            $applications->where('id_unit', $admin->id_unit);
        }

        $applicationIds = $applications->pluck('id');

        if ($applicationIds->isEmpty()) {
            return collect();
        }

        $incomingMessages = DB::table('pesan_pengajuan')
            ->whereIn('id_pengajuan', $applicationIds)
            ->where('pengirim_tipe', 'pemohon')
            ->orderBy('id')
            ->get(['id', 'id_pengajuan'])
            ->groupBy('id_pengajuan');

        if ($incomingMessages->isEmpty()) {
            return collect();
        }

        if ($admin->peran === 'admin_unit') {
            $responsibleAdminsByApplication = collect();
            $readAdminIds = [$admin->id];
        } else {
            $responsibleAdminsByApplication = DB::table('disposisi_pengajuan')
                ->whereIn('id_pengajuan', $applicationIds)
                ->where('status_disposisi', 'dikirim')
                ->orderByDesc('id')
                ->get(['id_pengajuan', 'id_admin_tujuan'])
                ->unique('id_pengajuan')
                ->keyBy('id_pengajuan');
            $readAdminIds = $responsibleAdminsByApplication
                ->pluck('id_admin_tujuan')
                ->unique()
                ->values()
                ->all();
        }

        $readThroughByApplicationAndAdmin = DB::table('pesan_pengajuan_baca')
            ->whereIn('id_pengajuan', $applicationIds)
            ->whereIn('id_admin', $readAdminIds)
            ->get(['id_pengajuan', 'id_admin', 'dibaca_sampai_pesan_id'])
            ->groupBy(fn ($row) => $row->id_pengajuan.'-'.$row->id_admin)
            ->map(fn ($rows) => (int) $rows->sortByDesc('dibaca_sampai_pesan_id')
                ->first()->dibaca_sampai_pesan_id);

        return $incomingMessages
            ->filter(function ($messages, $applicationId) use (
                $admin,
                $responsibleAdminsByApplication,
                $readThroughByApplicationAndAdmin
            ): bool {
                $responsibleAdminId = $admin->peran === 'admin_unit'
                    ? $admin->id
                    : $responsibleAdminsByApplication->get($applicationId)?->id_admin_tujuan;
                $readThroughMessageId = $responsibleAdminId
                    ? $readThroughByApplicationAndAdmin->get($applicationId.'-'.$responsibleAdminId)
                    : null;
                $latestIncomingMessageId = (int) $messages->last()->id;

                return $readThroughMessageId === null
                    || $readThroughMessageId < $latestIncomingMessageId;
            })
            ->keys()
            ->map(fn ($applicationId) => (int) $applicationId)
            ->values();
    }
}
