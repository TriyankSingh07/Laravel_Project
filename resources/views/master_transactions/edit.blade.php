<x-app-layout
    title="Update Master Transaction"
    :breadcrumbs="[
        ['label' => 'Home', 'url' => route('dashboard')],
        ['label' => 'Master Transactions', 'url' => route('master.index')],
        ['label' => 'Update'],
    ]"
>
    <h5 class="card-title">Update Transaction</h5>

    <form action="{{ route('master.update', $model->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <label for="name" class="col-sm-2 col-form-label">
                Name
            </label>
            <div class="col-sm-10">
                <input
                    type="text"
                    class="form-control @error('name') is-invalid @enderror"
                    id="name"
                    name="name"
                    value="{{ old('name', $model->name) }}"
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="row mb-3">
            <label for="status" class="col-sm-2 col-form-label">
                Status
            </label>
            <div class="col-sm-10">
                <select class="form-select" name="status" id="status">
                    <option value="1" {{ old('status', $model->status) == 1 ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ old('status', $model->status) == 0 ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>
        </div>

        <div class="text-end">
            <a href="{{ route('master.index') }}" class="btn btn-secondary">
                Back
            </a>

            <button type="submit" class="btn btn-primary">
                Update
            </button>
        </div>
    </form>
</x-app-layout>
