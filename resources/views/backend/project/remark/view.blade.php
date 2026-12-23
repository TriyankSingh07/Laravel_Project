<div class="border rounded-3 p-3 mt-5" id="remarks">

    <h5 class="fw-semibold mb-3">Important Remarks</h5>

    <div class="d-flex flex-wrap justify-content-between gap-2">
        <form action="{{ route('project.view', $project->id) }}#remarks" method="GET"
              class="d-flex flex-wrap gap-2">

            {{-- Keep the other table's search --}}
            @if(request()->filled('link_title'))
                <input type="hidden" name="link_title" value="{{ request('link_title') }}">
            @endif

            <input type="date" name="remark_date" class="form-control" style="width: 256px;"
                   placeholder="Search By Date" title="Search By Date" value="{{ request('remark_date') }}">

            <button type="submit" class="btn btn-primary"
                    style="background-color: #ffffff; color: #21A1FC; border-color: #21A1FC;">
                <i class="bi bi-search"></i> Search
            </button>

            <a href="{{ route('project.view', ['id' => $project->id] + request()->only('link_title')) }}#remarks"
               class="btn btn-secondary" aria-label="Reset">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </form>

        <a href="{{ route('project.remark.create', $project->id) }}" class="btn btn-primary"
           style="background-color: #21A1FC; color: #ffffff; border-color: #21A1FC;">
            <i class="bi bi-plus-lg"></i> Create
        </a>
    </div>

    <div class="table-responsive border rounded-3 overflow-hidden mt-3"
         style="border: 1px solid #e3e3e3 !important;">

        <table class="table align-middle mb-0">

            <thead>
                <tr>
                    <th style="width: 6%; background-color: #A2D2FF; color: #000000;">#</th>
                    <th style="width: 20%; background-color: #A2D2FF; color: #000000;">Date And Time</th>
                    <th style="background-color: #A2D2FF; color: #000000;">Remark</th>
                    <th style="width: 8%; background-color: #A2D2FF; color: #000000;">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($remarks as $item)

                    <tr>
                        <td>{{ $remarks->firstItem() + $loop->index }}</td>
                        <td>{{ $item->remark_date?->format('d/m/Y H:i') }}</td>
                        <td style="white-space: pre-line; overflow-wrap: anywhere;">{{ $item->remark }}</td>
                        <td>
                            <a href="{{ route('project.remark.edit', $item->id) }}"
                               class="btn btn-sm" aria-label="Edit"
                               style="color: #21A1FC; border: 1px solid #21A1FC; background-color: transparent;">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">No Remark found.</td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $remarks->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>

</div>
