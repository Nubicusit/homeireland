@extends('layouts.admin.main')
@section('content')
@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="spacer"></div>
  <div class="row">
      <div class="col-md-12">
          <div class="main-card mb-3 card">
              <div class="card-header">Banners
                  <div class="btn-actions-pane-right">
                      <div role="group" class="btn-group-sm btn-group">
                          <button class="active btn btn-focus" type="button" data-toggle="modal" data-target="#banner-create">Create new Banner</button>
                         
                      </div>
                  </div> 
              </div>
              <div class="table-responsive">
                  <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                      <thead>
                      <tr>
                          <th class="text-center">#</th>
                          <th class="text-center">Image</th>
                          <th class="text-center">Page</th>
                          <th class="text-center">Sort Order</th>
                          <th class="text-center">Status</th>
                          <th class="text-center">Actions</th>
                      </tr>
                      </thead>
                      <tbody>
                        @foreach ($banners as $banner)
                            <tr>
                                <td class="text-center text-muted">{{ $banner->id }}</td>
                                <td>
                                    <img width="100" src="{{ asset('uploads/banner/' . $banner->image) }}" alt="">
                                </td>
                                <td class="text-center">{{ ucfirst($banner->page) }}</td>
                                <td class="text-center">
                                    <input type="number" class="banner-sort" value="{{ $banner->sort_order }}"
                                        min="0" max="2147483647" aria-label="Sort order for banner {{ $banner->id }}"
                                        data-banner-id="{{ $banner->id }}">
                                </td>
                                <td class="text-center">
                                    <label class="switch">
                                        <input type="checkbox" class="banner-status" @checked($banner->status === 'active')
                                            aria-label="Active status for banner {{ $banner->id }}" data-banner-id="{{ $banner->id }}">
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                                        data-target="#banner-edit" data-item-id="{{ $banner->id }}" data-page="{{ $banner->page }}"
                                        data-sort-order="{{ $banner->sort_order }}" data-button-text="{{ $banner->button_text }}"
                                        data-button-url="{{ $banner->url }}">Edit</button>
                                    <button type="button" class="btn btn-danger btn-sm deletebtn" data-toggle="modal"
                                        data-target="#deletemodal" data-item-id="{{ $banner->id }}" data-modal="Banner">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                      </tbody>
                  </table>
              </div>

              <div class="d-flex justify-content-between card-footer">
               {{$banners->links()}}
              </div>
          </div>
      </div>
  </div>

@endsection

@push('admin-modals')
@foreach (['create' => 'New Banner', 'edit' => 'Edit Banner'] as $mode => $title)
    @php
        $editing = $mode === 'edit';
        $restore = $errors->any() && $editing === filled(old('id'));
    @endphp
    <div class="modal fade" id="banner-{{ $mode }}" tabindex="-1" role="dialog"
        aria-labelledby="banner-{{ $mode }}-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <form class="modal-content" action="{{ route('admin.banners.save') }}" method="post" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    <input type="hidden" name="id" value="{{ $restore ? old('id') : '' }}">
                @endif
                <div class="modal-header">
                    <h5 class="modal-title" id="banner-{{ $mode }}-title">{{ $title }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if ($restore)
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group">
                        <label for="banner-{{ $mode }}-page">Page</label>
                        <select class="form-control" name="page" id="banner-{{ $mode }}-page">
                            <option value="property">Property</option>
                            <option value="automobile" @selected($restore && old('page') === 'automobile')>Automobile</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="banner-{{ $mode }}-sort">Sort Order</label>
                        <input class="form-control" type="number" name="sort_order" id="banner-{{ $mode }}-sort"
                            min="0" max="2147483647" value="{{ $restore ? old('sort_order') : '' }}">
                    </div>
                    <div class="form-group">
                        <label for="banner-{{ $mode }}-text">Button Text</label>
                        <input class="form-control" type="text" name="button_text" id="banner-{{ $mode }}-text"
                            maxlength="100" value="{{ $restore ? old('button_text') : '' }}">
                    </div>
                    <div class="form-group">
                        <label for="banner-{{ $mode }}-url">Button URL</label>
                        <input class="form-control" type="text" name="button_url" id="banner-{{ $mode }}-url"
                            maxlength="2048" value="{{ $restore ? old('button_url') : '' }}">
                        <small class="form-text text-muted">Use a full HTTP or HTTPS URL or a site path such as /automobiles.</small>
                    </div>
                    <div class="form-group">
                        <label for="banner-{{ $mode }}-image">Image</label>
                        <input class="form-control" type="file" name="image" id="banner-{{ $mode }}-image"
                            accept="image/jpeg,image/png,image/gif,image/webp" @required(! $editing)>
                        @if ($editing)
                            <small class="form-text text-muted">Leave blank to keep the current image.</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Add New' }}</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

@if ($errors->any())
    <button type="button" id="reopen-banner-dialog" hidden data-toggle="modal"
        data-target="#banner-{{ filled(old('id')) ? 'edit' : 'create' }}"></button>
@endif

<script>
    $(function () {
        $('button[data-item-id][data-target="#banner-edit"]').on('click', function () {
            const banner = this.dataset;
            const fields = document.querySelector('#banner-edit form').elements;
            fields.id.value = banner.itemId;
            fields.page.value = banner.page;
            fields.sort_order.value = banner.sortOrder;
            fields.button_text.value = banner.buttonText;
            fields.button_url.value = banner.buttonUrl;
            fields.image.value = '';
        });

        document.getElementById('reopen-banner-dialog')?.click();

        $('.banner-status, .banner-sort').each(function () {
            let savedValue = this.type === 'checkbox' ? this.checked : this.value;
            $(this).on('change', function () {
                const input = this;
                const isStatus = input.type === 'checkbox';
                if (!input.checkValidity()) {
                    input.reportValidity();
                    return;
                }

                const value = isStatus ? input.checked : input.value;
                input.disabled = true;
                $.post(isStatus ? @json(url('admin/change_status')) : @json(url('admin/change_order')), {
                    _token: @json(csrf_token()),
                    modal: 'Banner',
                    findid: input.dataset.bannerId,
                    val: isStatus ? (value ? 'active' : 'inactive') : value
                }).done(function () {
                    savedValue = value;
                    if (!isStatus) {
                        $(input).closest('tr').find('[data-target="#banner-edit"]').attr('data-sort-order', value);
                    }
                }).fail(function () {
                    input[isStatus ? 'checked' : 'value'] = savedValue;
                    window.alert('The banner change could not be saved. Please try again.');
                }).always(function () {
                    input.disabled = false;
                });
            });
        });
    });
</script>
@endpush
