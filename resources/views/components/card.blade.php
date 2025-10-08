@props(['icon', 'title', 'count' => 0, 'color' => 'primary'])

<div>
    <div class="card">
        <div class="card-body">
            <div class="card-title d-flex align-items-start justify-content-between">
                <div class="avatar flex-shrink-0">
                    <i class="{{ $icon }} text-{{ $color }} fs-2"></i>
                </div>
                <div class="dropdown">
                    <button class="btn p-0" type="button" id="cardOpt{{ Str::random(4) }}" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt6">
                        <a class="dropdown-item" href="javascript:void(0);">View Details</a>
                        <a class="dropdown-item" href="javascript:void(0);">Manage</a>
                    </div>
                </div>
            </div>

            <span class="text-muted fw-semibold">{{ $title }}</span>
            <h3 class="card-title text-nowrap mb-1 mt-1 fw-bold">{{ $count }}</h3>
        </div>
    </div>
</div>