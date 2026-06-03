@if ($status === 'approved')
    <span class="badge w-100 py-1"
        style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">Disetujui</span>
@elseif($status === 'rejected')
    <span class="badge w-100 py-1"
        style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;">Ditolak</span>
@else
    <span class="badge w-100 py-1"
        style="background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a;">Pending</span>
@endif
