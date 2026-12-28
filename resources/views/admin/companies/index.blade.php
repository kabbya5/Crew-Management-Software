
@extends('layouts.admin')

@section('link')
    <style>
        .company-modal {
            width: min(650px, 95vw);
        }

        .company-modal form {
            padding: 0;
            margin: 0;
        }

        .company-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border: 1px solid var(--border, #ddd);
            border-radius: 8px;
            padding: 4px;
            background: #fff;
        }

        .logo-preview {
            width: 110px;
            height: 110px;
            object-fit: contain;
            border: 1px solid var(--border, #ddd);
            border-radius: 8px;
            padding: 5px;
            background: #fff;
            margin-top: 10px;
        }

        .company-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .company-info strong {
            font-size: 14px;
        }

        .company-address {
            max-width: 230px;
            white-space: normal;
            font-size: 13px;
        }

        .company-modal .logo-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        @media(max-width: 768px) {
            .company-modal {
                max-height: 90vh;
                overflow-y: auto;
            }
        }
    </style>
@endsection

@section('content')

    <div id="page">

        {{-- Page Header --}}
        <div class="head">

            <div>
                <div class="eyebrow">Administration</div>

                <h1>Company Management</h1>

                <div class="muted">
                    Manage companies and their contact information.
                </div>
            </div>

            <div class="actions">

                @if(auth()->user()->hasRole('super-admin') ||
                    auth()->user()->hasPermission('companies.create'))

                    <button type="button"
                        class="btn primary modal-btn"
                        data-company="{}">

                        + New Company

                    </button>

                @endif

            </div>

        </div>


        {{-- Search --}}
        <div class="card" style="padding:15px;margin-bottom:15px;">

            <form action="{{ route('admin.companies.index') }}"
                method="GET"
                style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">

                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search company, email or phone..."
                    style="flex:1;min-width:200px;">

                <button type="submit" class="btn primary">
                    Search
                </button>

                @if(request('search'))

                    <a href="{{ route('admin.companies.index') }}" class="btn">
                        Clear
                    </a>

                @endif

            </form>

        </div>


        {{-- Company Table --}}
        <div class="card">

            <div class="tablewrap">

                <table>

                    <thead>
                        <tr>
                            <th style="width:60px">#</th>
                            <th>Logo</th>
                            <th>Company Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th style="width:fit-content;text-align:center">
                                Actions
                            </th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($companies as $company)

                            <tr>

                                {{-- Serial --}}
                                <td>
                                    {{ $loop->iteration + ($companies->firstItem() - 1) }}
                                </td>


                                {{-- Logo --}}
                                <td>

                                    @if($company->logo)

                                        <img src="{{ asset($company->logo) }}"
                                            alt="{{ $company->name }}"
                                            class="company-logo">

                                    @else

                                        <span class="muted">No Logo</span>

                                    @endif

                                </td>


                                {{-- Company Name --}}
                                <td>

                                    <div class="company-info">

                                        <strong>
                                            {{ $company->name }}
                                        </strong>

                                    </div>

                                </td>


                                {{-- Phone --}}
                                <td>
                                    {{ $company->phone ?: 'N/A' }}
                                </td>


                                {{-- Email --}}
                                <td>
                                    {{ $company->email ?: 'N/A' }}
                                </td>


                                {{-- Address --}}
                                <td>

                                    <div class="company-address">
                                        {{ $company->address ?: 'N/A' }}
                                    </div>

                                </td>


                                {{-- Status --}}
                                <td>

                                    <span class="badge {{ $company->status ? 'success' : 'danger' }}">

                                        {{ $company->status ? 'Active' : 'Inactive' }}

                                    </span>

                                </td>


                                {{-- Created At --}}
                                <td>
                                    {{ $company->created_at?->format('Y-m-d') }}
                                </td>


                                {{-- Actions --}}
                                <td>

                                    <div class="actions"
                                        style="display:flex;justify-content:center;align-items:center;gap:.5rem;">

                                        {{-- Edit --}}
                                        @if(auth()->user()->hasRole('super-admin') ||
                                            auth()->user()->hasPermission('companies.edit'))

                                            <button type="button"
                                                class="btn primary modal-btn"

                                                data-url="{{ route('admin.companies.update', $company->id) }}"

                                                data-company="{{ json_encode([
                                                    'id' => $company->id,
                                                    'name' => $company->name,
                                                    'logo' => asset($company->logo),
                                                    'phone' => $company->phone,
                                                    'email' => $company->email,
                                                    'address' => $company->address,
                                                    'status' => $company->status,
                                                ]) }}">

                                                Edit

                                            </button>

                                        @endif


                                        {{-- Delete --}}
                                        @if(auth()->user()->hasRole('super-admin') ||
                                            auth()->user()->hasPermission('companies.delete'))

                                            <form action="{{ route('admin.companies.destroy', $company->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this company?')">

                                                @csrf

                                                @method('DELETE')

                                                <button type="submit" class="btn danger">
                                                    Delete
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    No companies found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            @if($companies->hasPages())

                <x-custom-pagination :data="$companies" />

            @endif

        </div>


        <footer>
            MARITIME UNIFIED HRMS • Company Management
        </footer>

    </div>



    {{-- Create / Edit Company Modal --}}
    <dialog id="modal" class="company-modal">

        <form id="editor"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <input type="hidden"
                name="_method"
                id="form-method"
                value="POST">


            {{-- Modal Header --}}
            <div class="modalhead">

                <h2 id="modal-title" style="margin:0">
                    New Company
                </h2>

                <button class="btn"
                    type="button"
                    onclick="closeModal()">

                    ✕

                </button>

            </div>


            {{-- Modal Body --}}
            <div class="modalbody">

                <div class="error" id="formerror" role="alert"></div>


                <div class="formgrid">


                    {{-- Company Name --}}
                    <div class="full">

                        <label>Company Name *</label>

                        <input type="text"
                            id="f-name"
                            name="name"
                            placeholder="Enter company name"
                            maxlength="255"
                            required>

                    </div>


                    {{-- Company Logo --}}
                    <div class="full logo-field">

                        <label>Company Logo</label>

                        <input type="file"
                            id="f-logo"
                            name="logo"
                            accept=".jpg,.jpeg,.png,.webp">

                        <div>

                            <img id="logo-preview"
                                class="logo-preview"
                                src=""
                                alt="Company Logo"
                                style="display:none;">

                        </div>

                        <small class="muted">
                            Supported formats: JPG, JPEG, PNG, WEBP. Maximum size: 2MB.
                        </small>

                    </div>


                    {{-- Phone --}}
                    <div>

                        <label>Phone Number</label>

                        <input type="text"
                            id="f-phone"
                            name="phone"
                            placeholder="Enter phone number"
                            maxlength="30">

                    </div>


                    {{-- Email --}}
                    <div>

                        <label>Email Address</label>

                        <input type="email"
                            id="f-email"
                            name="email"
                            placeholder="company@example.com">

                    </div>


                    {{-- Address --}}
                    <div class="full">

                        <label>Address</label>

                        <textarea id="f-address"
                            name="address"
                            rows="3"
                            placeholder="Enter company address"></textarea>

                    </div>


                    {{-- Status --}}
                    <div class="full">

                        <label>Status</label>

                        <select id="f-status" name="status">
                            <option value="0">Inactive</option>
                            <option value="1">Active</option>
                        </select>
                    </div>
                </div>

            </div>


            {{-- Modal Footer --}}
            <div class="modalfoot">

                <button class="btn"
                    type="button"
                    onclick="closeModal()">

                    Cancel

                </button>

                <button class="btn primary"
                    type="submit"
                    id="submit-btn">

                    Save Company

                </button>

            </div>

        </form>

    </dialog>

@endsection



@section('js')

    <script>

        // Open Create / Edit Modal
        $(document).on('click', '.modal-btn', function() {

            let rawCompany = $(this).attr('data-company') || '{}';

            let company = JSON.parse(rawCompany);

            let isEdit = !!company.id;

            let $modal = $('.company-modal');

            let $form = $modal.find('#editor');


            // Reset form
            $form[0].reset();

            $('#formerror').html('');

            $('#logo-preview')
                .attr('src', '')
                .hide();


            // Form action
            $form.attr(
                'action',
                isEdit
                    ? $(this).data('url')
                    : "{{ route('admin.companies.store') }}"
            );


            // HTTP method
            $('#form-method').val(isEdit ? 'PUT' : 'POST');


            // Modal title
            $('#modal-title').text(
                isEdit ? 'Edit Company' : 'New Company'
            );


            // Submit button
            $('#submit-btn').text(
                isEdit ? 'Update Company' : 'Save Company'
            );


            // Populate fields
            $('#f-name').val(company.name || '');

            $('#f-phone').val(company.phone || '');

            $('#f-email').val(company.email || '');

            $('#f-address').val(company.address || '');

            $('#f-status').val(
                isEdit ? (company.status ? 1 : 0) : 1
            );


            // Existing logo preview
            if (isEdit && company.logo) {

                $('#logo-preview')
                    .attr('src', company.logo)
                    .show();

            }


            // Open modal
            $modal[0].showModal();

        });



        // Preview selected logo
        $(document).on('change', '#f-logo', function() {

            let file = this.files[0];

            if (file) {

                let url = URL.createObjectURL(file);

                $('#logo-preview')
                    .attr('src', url)
                    .show();

            } else {

                $('#logo-preview')
                    .attr('src', '')
                    .hide();

            }

        });



        // Close Modal
        function closeModal() {

            let modal = document.querySelector('.company-modal');

            if (modal && modal.open) {
                modal.close();
            }

        }

    </script>

@endsection
