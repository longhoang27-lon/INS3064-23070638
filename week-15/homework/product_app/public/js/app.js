/*
 * Name:       Pham Hoang Long
 * Student ID: 23070638
 * Date:       2026-12-20
 * Task:       Week 15 - Homework 15: AJAX Product Management - all jQuery / AJAX code
 *             1. Load the product list from the JSON API (no page reload)
 *             2. Live search with a 300 ms debounce + category filter (combined)
 *             3. Add a product in a modal (FormData, image upload, validation errors)
 *             4. Delete with confirm() and a fade-out animation
 *             5. Loading spinner, notifications, friendly error handling
 *             Every request sends X-Requested-With and the CSRF token header.
 */
$(function () {
    'use strict';

    var $rows = $('#product-rows');
    if ($rows.length === 0) {
        return; // only the product list page uses this script
    }

    var API_PRODUCTS = 'index.php?route=api/products';
    var $search      = $('#search-input');
    var $category    = $('#category-filter');
    var $spinner     = $('#loading');
    var $modal       = $('#product-modal');
    var $form        = $('#product-form');
    var searchTimer  = null;   // debounce timer
    var lastRequest  = null;   // the running list request (an older one is cancelled)
    var running      = 0;      // how many requests are running (for the spinner)

    // ---------- Every AJAX request: AJAX header + CSRF token ----------
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json'
    });

    // With JavaScript the page is filled by AJAX: hide the no-JS controls
    $('.js-hide').hide();

    // ---------- Loading spinner ----------
    function startLoading() {
        running++;
        $spinner.prop('hidden', false);
    }
    function stopLoading() {
        running = Math.max(0, running - 1);
        if (running === 0) {
            $spinner.prop('hidden', true);
        }
    }

    // ---------- Notifications (auto-dismiss after 3 s; errors can have a Retry button) ----------
    function notify(type, message, retry) {
        var $note = $('<div>', { 'class': 'notification notification-' + type, role: 'alert' })
            .append($('<span>').text(message)); // .text() = no HTML injection

        if (retry) {
            $('<button>', { type: 'button', 'class': 'btn btn-small', text: 'Retry' })
                .on('click', function () { $note.remove(); retry(); })
                .appendTo($note);
        }
        $note.hide().appendTo('#notifications').fadeIn(200);

        if (!retry) {
            setTimeout(function () {
                $note.fadeOut(400, function () { $note.remove(); });
            }, 3000);
        }
    }

    // A clear message for every kind of failure
    function errorMessage(xhr) {
        if (xhr.statusText === 'abort') {
            return null;                                    // we cancelled it ourselves
        }
        if (xhr.status === 0) {
            return 'Network error: cannot reach the server. Check your connection.';
        }
        if (xhr.responseJSON && xhr.responseJSON.message) {
            return xhr.responseJSON.message;                // message from our PHP API
        }
        if (xhr.status >= 500) {
            return 'Server error (' + xhr.status + '). Something went wrong. Please try again.';
        }
        return 'Something went wrong. Please try again.';   // e.g. the answer was not JSON
    }

    function handleCommonErrors(xhr) {
        if (xhr.status === 401) {                           // session expired
            notify('error', errorMessage(xhr));
            setTimeout(function () { window.location = 'index.php?route=login'; }, 1500);
            return true;
        }
        return false;
    }

    // ---------- Build one table row from JSON (same markup as _product_row.php) ----------
    function buildRow(p) {
        var $img = p.image_url
            ? $('<img>', { src: p.image_url, alt: p.name, 'class': 'thumb' })
            : $('<span>', { 'class': 'thumb no-image', text: 'No image' });

        var $tag = p.category_name === null
            ? $('<span>', { 'class': 'tag tag-none', text: 'Uncategorized' })
            : $('<span>', { 'class': 'tag', text: p.category_name });

        return $('<tr>', { 'data-id': p.id }).append(
            $('<td>', { 'data-label': 'Image' }).append($img),
            $('<td>', { 'data-label': 'Name' }).append(
                $('<a>', { href: p.show_url }).append($('<strong>').text(p.name))
            ),
            $('<td>', { 'data-label': 'Category' }).append($tag),
            $('<td>', { 'data-label': 'Price', 'class': 'price', text: p.price_label }),
            $('<td>', { 'data-label': 'Updated', text: p.updated_at }),
            $('<td>', { 'data-label': 'Actions', 'class': 'actions' }).append(
                $('<a>', { href: p.show_url, 'class': 'btn btn-small', text: 'View' }), ' ',
                $('<a>', { href: p.edit_url, 'class': 'btn btn-small btn-grey', text: 'Edit' }), ' ',
                $('<a>', { href: p.delete_url, 'class': 'btn btn-small btn-red js-delete', text: 'Delete',
                           'data-id': p.id, 'data-name': p.name })
            )
        );
    }

    function updateCount() {
        var n = $rows.children('tr').length;
        $('#result-count').text(n + ' product(s) found');
        $('#no-results').prop('hidden', n > 0);
    }

    // ---------- 1. Load the list (search + category together) ----------
    function loadProducts() {
        if (lastRequest) {
            lastRequest.abort(); // only the newest answer matters
        }
        startLoading();

        lastRequest = $.ajax({
            url: API_PRODUCTS,
            method: 'GET',
            data: { search: $.trim($search.val()), category_id: $category.val() }
        })
            .done(function (response) {
                if (!response || response.success !== true || !$.isArray(response.data)) {
                    notify('error', 'Unexpected answer from the server.', loadProducts);
                    return;
                }
                // Render the JSON into the table
                $rows.empty();
                $.each(response.data, function (i, product) {
                    $rows.append(buildRow(product));
                });
                $rows.children('tr').hide().fadeIn(200);
                updateCount();
            })
            .fail(function (xhr) {
                if (handleCommonErrors(xhr)) { return; }
                var message = errorMessage(xhr);
                if (message) {
                    notify('error', message, loadProducts); // Retry button
                }
            })
            .always(function () {
                lastRequest = null;
                stopLoading(); // also after an error
            });
    }

    // ---------- 2. Live search with debounce (300 ms after the last key) ----------
    $search.on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadProducts, 300);
    });

    // Category filter: no need to wait
    $category.on('change', function () {
        clearTimeout(searchTimer);
        loadProducts();
    });

    // Enter in the search box must not reload the page
    $('#filter-form').on('submit', function (event) {
        event.preventDefault();
        clearTimeout(searchTimer);
        loadProducts();
    });

    // ---------- 3. Add product in a modal ----------
    function clearErrors() {
        $form.find('.field-error').text('');
        $form.find('.invalid').removeClass('invalid');
        $('#form-error').prop('hidden', true).text('');
    }

    function openModal() {
        $form[0].reset();
        clearErrors();
        $modal.prop('hidden', false).hide().fadeIn(150);
        $('#m-name').trigger('focus');
    }

    function closeModal() {
        $modal.fadeOut(150, function () { $modal.prop('hidden', true); });
    }

    $('#add-product-btn').on('click', function (event) {
        event.preventDefault(); // without JS this link opens the normal form
        openModal();
    });
    $modal.on('click', '.js-close-modal', closeModal);
    $modal.on('click', function (event) {
        if (event.target === this) { closeModal(); } // click on the dark background
    });
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape' && !$modal.prop('hidden')) { closeModal(); }
    });

    $form.on('submit', function (event) {
        event.preventDefault();
        clearErrors();

        var formData = new FormData(this); // includes the image file
        var $button  = $('#save-product').prop('disabled', true).text('Saving…');
        startLoading();

        $.ajax({
            url: API_PRODUCTS,
            method: 'POST',
            data: formData,
            processData: false, // FormData must be sent as it is
            contentType: false  // the browser sets multipart/form-data with the boundary
        })
            .done(function (response) {
                if (!response || response.success !== true) {
                    $('#form-error').prop('hidden', false).text('Unexpected answer from the server.');
                    return;
                }
                closeModal();
                $('#no-results').prop('hidden', true);
                buildRow(response.data).hide().prependTo($rows).fadeIn(400).addClass('row-new');
                updateCount();
                notify('success', response.message);
            })
            .fail(function (xhr) {
                if (handleCommonErrors(xhr)) { return; }
                var json = xhr.responseJSON;
                if (xhr.status === 400 && json && json.errors) {
                    // Validation errors next to each field, the form stays open
                    $.each(json.errors, function (field, message) {
                        $form.find('.field-error[data-for="' + field + '"]').text(message);
                        $form.find('[name="' + field + '"]').addClass('invalid');
                    });
                    $('#form-error').prop('hidden', false).text('Please fix the errors below.');
                } else {
                    $('#form-error').prop('hidden', false).text(errorMessage(xhr));
                }
            })
            .always(function () {
                $button.prop('disabled', false).text('Save product');
                stopLoading();
            });
    });

    // ---------- 4. Delete with confirmation + fade-out ----------
    // Delegated handler: also works for rows added later by AJAX
    $rows.on('click', '.js-delete', function (event) {
        event.preventDefault(); // without JS the link opens the confirmation page
        var $link = $(this);
        var id    = $link.data('id');
        var name  = $link.data('name');

        if (!window.confirm('Delete "' + name + '"? This cannot be undone.')) {
            return;
        }

        var $row = $link.closest('tr');
        startLoading();

        $.ajax({
            url: API_PRODUCTS + '&id=' + encodeURIComponent(id),
            method: 'DELETE'
        })
            .done(function (response) {
                $row.fadeOut(400, function () {
                    $row.remove();
                    updateCount();
                });
                notify('success', response.message);
            })
            .fail(function (xhr) {
                if (handleCommonErrors(xhr)) { return; }
                notify('error', errorMessage(xhr) || 'Could not delete the product.');
                if (xhr.status === 404) {
                    $row.fadeOut(400, function () { $row.remove(); updateCount(); });
                }
            })
            .always(stopLoading);
    });

    // ---------- Start: load the list with AJAX ----------
    loadProducts();
});
