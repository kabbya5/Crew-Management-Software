
@extends('layouts.admin')

@section('content')
    <div id="page">

        <div class="head">
            <div>
                <div class="eyebrow">Administration</div>
                <h1>Rank Management</h1>
                <div class="muted">Manage maritime crew ranks and their availability.</div>
            </div>

            <div class="actions">
                <button type="button"
                    class="btn primary modal-btn"
                    data-rank="{}"
                    data-target=".rank-modal">
                    + New Rank
                </button>
            </div>
        </div>

        <div class="card">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Rank Name</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width:150px;text-align:center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($all_ranks as $rank)
                            <tr>
                                <td>{{ $loop->iteration + ($all_ranks->firstItem() - 1) }}</td>

                                <td>
                                    <strong>{{ $rank->name }}</strong>
                                </td>

                                <td>
                                    <span class="badge {{ $rank->status ? 'success' : 'danger' }}">
                                        {{ $rank->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $rank->created_at?->format('Y-m-d') }}
                                </td>

                                <td>
                                    <div class="actions"
                                        style="display:flex;justify-content:center;gap:.5rem">

                                        <button
                                            type="button"
                                            class="btn primary modal-btn"
                                            data-url="{{ route('admin.ranks.update', $rank->id) }}"
                                            data-rank="{{ json_encode($rank) }}"
                                            data-target=".rank-modal">
                                            Edit
                                        </button>

                                        {{-- <form
                                            action="{{ route('admin.ranks.destroy', $rank->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this rank?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn danger">
                                                Delete
                                            </button>
                                        </form> --}}

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    No ranks found / কোনো র‍্যাংক নেই
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($all_ranks->hasPages())
                <x-custom-pagination :data="$all_ranks" />
            @endif
        </div>

        <footer>
            MARITIME UNIFIED HRMS • Rank Management
        </footer>

    </div>


    {{-- Add / Edit Rank Modal --}}
    <dialog id="modal" class="rank-modal">
        <form id="editor" method="POST">

            @csrf

            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="modalhead">
                <h2 id="modal-title" style="margin:0">New rank</h2>

                <button class="btn" type="button" onclick="closeModal()">
                    ✕
                </button>
            </div>

            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>

                <div class="formgrid">

                    <div class="full">
                        <label>Rank name *</label>

                        <input
                            type="text"
                            id="f-name"
                            name="name"
                            placeholder="Enter rank name"
                            required>
                    </div>

                    <div class="full">
                        <label>Status</label>

                        <select id="f-status" name="status">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>

                </div>
            </div>

            <div class="modalfoot">
                <button class="btn" type="button" onclick="closeModal()">
                    Cancel
                </button>

                <button class="btn primary" type="submit" id="submit-btn">
                    Save rank
                </button>
            </div>

        </form>
    </dialog>

@endsection


@section('js')
    <script>
        $(document).on('click', '.modal-btn', function() {

            let rank = $(this).data('rank') || {};

            let isEdit = !!rank.id;

            let $modal = $('.rank-modal');
            let $form = $modal.find('#editor');

            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            // Form action
            $form.attr(
                'action',
                isEdit
                    ? $(this).data('url')
                    : "{{ route('admin.ranks.store') }}"
            );

            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');

            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit rank' : 'New rank'
            );

            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update rank' : 'Save rank'
            );

            // Field mapping
            let fields = {
                name: 'name',
                status: 'status'
            };

            // Populate form
            $.each(fields, function(inputName, dbField) {

                let value = rank[dbField] ?? '';

                $form.find('[name="' + inputName + '"]').val(value);

            });

            // Open modal
            $modal[0].showModal();

        });
    </script>
@endsection
