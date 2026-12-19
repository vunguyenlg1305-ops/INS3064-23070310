/* INS3064 Week 15 — jQuery AJAX Product Management System */
$(function () {
    const $app = $('#ajax-product-app');
    if ($app.length === 0) return;

    const csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
    const $tbody = $('#products-tbody');
    const $countInfo = $('#product-count-info');
    const $spinner = $('#loading-overlay');
    const $modal = $('#add-product-modal');
    const $modalErrors = $('#modal-errors');

    // Configure global AJAX headers (CSRF + X-Requested-With)
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': csrfToken
        }
    });

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, function (m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
        });
    }

    function showToast(type, message) {
        const $toast = $('<div>')
            .addClass('toast toast-' + type)
            .text(message)
            .appendTo('#toast-container')
            .hide()
            .fadeIn(180);
        setTimeout(() => $toast.fadeOut(280, () => $toast.remove()), 3200);
    }

    function setLoading(isLoading) {
        if (isLoading) {
            $spinner.addClass('visible').attr('aria-hidden', 'false');
        } else {
            $spinner.removeClass('visible').attr('aria-hidden', 'true');
        }
    }

    function debounce(fn, delay) {
        let timer = null;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    function buildRow(p) {
        const id = Number(p.id);
        const name = escapeHtml(p.name);
        const cat = escapeHtml(p.category_name || 'Uncategorized');
        const price = Number(p.price).toFixed(2);
        const updated = escapeHtml(p.updated_at || '');
        const thumb = p.image
            ? `<img class="thumb" src="uploads/${escapeHtml(p.image)}" alt="${name}">`
            : `<span class="thumb-placeholder">No img</span>`;

        return `<tr data-product-id="${id}">
            <td>${id}</td>
            <td>
                <div class="prod-cell">
                    ${thumb}
                    <a href="index.php?route=/products/show&amp;id=${id}"><strong>${name}</strong></a>
                </div>
            </td>
            <td><span class="badge">${cat}</span></td>
            <td>$${price}</td>
            <td>${updated}</td>
            <td class="actions">
                <a class="btn btn-sm btn-secondary" href="index.php?route=/products/show&amp;id=${id}">View</a>
                <a class="btn btn-sm btn-edit" href="index.php?route=/products/edit&amp;id=${id}">Edit</a>
                <button type="button" class="btn btn-sm btn-danger btn-ajax-delete" data-id="${id}" data-name="${name}">Delete</button>
            </td>
        </tr>`;
    }

    function fetchProducts() {
        const search = $('#ajax-search').val().trim();
        const categoryId = $('#ajax-category').val();
        const params = { route: '/api/products' };
        if (search !== '') params.search = search;
        if (categoryId !== '') params.category_id = categoryId;

        setLoading(true);
        $.ajax({
            url: 'index.php',
            method: 'GET',
            dataType: 'json',
            data: params,
            success: function (res) {
                if (!res.success) {
                    showToast('error', res.message || 'Could not load products.');
                    return;
                }
                const list = res.data?.products || [];
                $tbody.empty();
                if (list.length === 0) {
                    $tbody.append('<tr><td colspan="6" class="muted">No products match your filter.</td></tr>');
                } else {
                    list.forEach((p) => $tbody.append(buildRow(p)));
                }
                $countInfo.text(
                    search
                        ? `Showing ${list.length} product(s) for "${search}"`
                        : `Showing ${list.length} product(s)`
                );
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                showToast('error', msg);
            },
            complete: function () {
                setLoading(false);
            }
        });
    }

    // Modal controls
    function openModal() {
        $modalErrors.hide().empty();
        $('#ajax-add-form')[0].reset();
        $modal.fadeIn(180).attr('aria-hidden', 'false');
    }
    function closeModal() {
        $modal.fadeOut(160).attr('aria-hidden', 'true');
    }
    $('#open-add-modal').on('click', openModal);
    $('.modal-close').on('click', closeModal);
    $modal.on('click', function (e) { if (e.target === this) closeModal(); });
    $(document).on('keydown', function (e) { if (e.key === 'Escape' && $modal.is(':visible')) closeModal(); });

    // Add Product via AJAX (FormData supports image upload)
    $('#ajax-add-form').on('submit', function (e) {
        e.preventDefault();
        $modalErrors.hide().empty();

        const formData = new FormData(this);
        formData.set('csrf_token', csrfToken);

        setLoading(true);
        $.ajax({
            url: 'index.php?route=/api/products',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.success && res.data) {
                    closeModal();
                    showToast('success', res.message || 'Product created successfully!');
                    fetchProducts();
                } else {
                    const errs = Object.values(res.errors || { msg: res.message || 'Validation failed.' });
                    $modalErrors.html('<ul>' + errs.map((m) => `<li>${escapeHtml(m)}</li>`).join('') + '</ul>').show();
                }
            },
            error: function (xhr) {
                const json = xhr.responseJSON;
                if (json?.errors) {
                    const errs = Object.values(json.errors);
                    $modalErrors.html('<ul>' + errs.map((m) => `<li>${escapeHtml(m)}</li>`).join('') + '</ul>').show();
                } else {
                    showToast('error', json?.message || 'Something went wrong. Please try again.');
                }
            },
            complete: function () {
                setLoading(false);
            }
        });
    });

    // Delete Product via AJAX (Event delegation)
    $(document).on('click', '.btn-ajax-delete', function () {
        const $btn = $(this);
        const id = $btn.data('id');
        const name = $btn.data('name');
        if (!confirm(`Delete "${name}"?`)) return;

        setLoading(true);
        $.ajax({
            url: `index.php?route=/api/products/${encodeURIComponent(id)}`,
            method: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    $btn.closest('tr').fadeOut(280, function () {
                        $(this).remove();
                        if ($tbody.children().length === 0) {
                            $tbody.append('<tr><td colspan="6" class="muted">No products found.</td></tr>');
                        }
                    });
                    showToast('success', res.message || 'Product deleted successfully!');
                } else {
                    showToast('error', res.message || 'Delete failed.');
                }
            },
            error: function (xhr) {
                showToast('error', xhr.responseJSON?.message || 'Something went wrong. Please try again.');
            },
            complete: function () {
                setLoading(false);
            }
        });
    });

    // Live search (300ms debounce) + category filter
    const debouncedFetch = debounce(fetchProducts, 300);
    $('#ajax-search').on('keyup', debouncedFetch);
    $('#ajax-category').on('change', fetchProducts);
    $('#ajax-reset').on('click', function () {
        $('#ajax-search').val('');
        $('#ajax-category').val('');
        fetchProducts();
    });

    // Initial AJAX load
    fetchProducts();
});
