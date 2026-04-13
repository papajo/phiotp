(function ($) {
    'use strict';

    var PM = {
        init: function () {
            this.bindQuickCreate();
            this.bindQuickPage();
            this.bindDeleteActions();
            this.bindImageUploads();
        },

        ajax: function (action, data, callback) {
            data = data || {};
            data.action = 'phiotp_' + action;
            data.nonce = phiotpManager.nonce;

            $.ajax({
                url: phiotpManager.ajaxUrl,
                type: 'POST',
                data: data,
                success: function (res) {
                    if (res.success) {
                        if (callback) callback(res.data);
                    } else {
                        PM.toast(res.data && res.data.message ? res.data.message : phiotpManager.strings.error, 'error');
                    }
                },
                error: function () {
                    PM.toast(phiotpManager.strings.error, 'error');
                }
            });
        },

        toast: function (message, type) {
            type = type || 'info';
            var $toast = $('#phiotp-toast');
            $toast.removeClass('phiotp-toast--success phiotp-toast--error phiotp-toast--info');
            $toast.addClass('phiotp-toast--' + type);
            $toast.find('.phiotp-toast__message').text(message);
            $toast.show();
            clearTimeout($toast.data('timer'));
            $toast.data('timer', setTimeout(function () {
                $toast.fadeOut(300);
            }, 3000));
        },

        showModal: function (id) {
            var $overlay = $('#' + id);
            $overlay.show();
            $overlay.find('input[type="text"], input[type="date"], textarea').val('');
            $overlay.find('input[type="checkbox"]').prop('checked', false);
            $overlay.find('.phiotp-image-preview').empty();
            $overlay.find('input[name="thumbnail_id"]').val('');
            $overlay.find('select[name="status"]').val('draft');
            $overlay.off('click.phiotp').on('click.phiotp', function (e) {
                if ($(e.target).hasClass('phiotp-modal-overlay')) {
                    $overlay.hide();
                }
            });
            $overlay.find('.phiotp-modal__close').off('click').on('click', function () {
                $overlay.hide();
            });
            $overlay.find('input[type="text"]').first().focus();
        },

        hideModal: function (id) {
            $('#' + id).hide();
        },

        bindQuickCreate: function () {
            var self = this;

            $('[href*="post-new.php?post_type=artifact"]').on('click', function (e) {
                if ($(this).hasClass('button-hero') || $(this).parents('.phiotp-quick-actions-grid').length) {
                    return;
                }
            });

            $('#phiotp-quick-cancel, #phiotp-quick-create-overlay .phiotp-modal__close').on('click', function () {
                self.hideModal('phiotp-quick-create-overlay');
            });

            $('#phiotp-quick-submit').on('click', function () {
                var $btn = $(this);
                var title = $('#phiotp-quick-title').val().trim();
                if (!title) {
                    $('#phiotp-quick-title').focus().css('border-color', '#d63638');
                    return;
                }
                $('#phiotp-quick-title').css('border-color', '');

                $btn.prop('disabled', true).text(phiotpManager.strings.saving);

                var data = {
                    title: title,
                    subtitle: $('#phiotp-quick-subtitle').val(),
                    excerpt: $('#phiotp-quick-excerpt').val(),
                    location: $('#phiotp-quick-location').val(),
                    date: $('#phiotp-quick-date').val(),
                    status: $('#phiotp-quick-status').val(),
                    thumbnail_id: $('#phiotp-quick-thumbnail-id').val(),
                    categories: $('#phiotp-quick-category').val() ? [$('#phiotp-quick-category').val()] : [],
                    featured: $('#phiotp-quick-create-overlay input[name="featured"]:checked').val() ? 1 : 0,
                };

                self.ajax('create_artifact', data, function (res) {
                    $btn.prop('disabled', false).text(phiotpManager.strings.saved);
                    self.toast(phiotpManager.strings.saved, 'success');
                    self.hideModal('phiotp-quick-create-overlay');

                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                });
            });
        },

        bindQuickPage: function () {
            var self = this;

            $('#phiotp-page-cancel, #phiotp-quick-page-overlay .phiotp-modal__close').on('click', function () {
                self.hideModal('phiotp-quick-page-overlay');
            });

            $('#phiotp-page-submit').on('click', function () {
                var $btn = $(this);
                var title = $('#phiotp-page-title').val().trim();
                if (!title) {
                    $('#phiotp-page-title').focus().css('border-color', '#d63638');
                    return;
                }
                $('#phiotp-page-title').css('border-color', '');

                $btn.prop('disabled', true).text(phiotpManager.strings.saving);

                var data = {
                    title: title,
                    status: $('#phiotp-page-status').val(),
                    template: $('#phiotp-page-template').val(),
                    thumbnail_id: $('#phiotp-page-thumbnail-id').val(),
                };

                self.ajax('create_page', data, function (res) {
                    $btn.prop('disabled', false).text(phiotpManager.strings.saved);
                    self.toast(phiotpManager.strings.saved, 'success');
                    self.hideModal('phiotp-quick-page-overlay');

                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                });
            });
        },

        bindDeleteActions: function () {
            var self = this;
            var pendingDelete = null;

            $(document).on('click', '.phiotp-quick-delete', function (e) {
                e.preventDefault();
                var $btn = $(this);
                pendingDelete = {
                    id: $btn.data('id'),
                    type: $btn.data('type'),
                    $row: $btn.closest('.phiotp-recent-item, tr'),
                };
                self.showModal('phiotp-confirm-overlay');
            });

            $('#phiotp-confirm-cancel, #phiotp-confirm-overlay .phiotp-modal__close').on('click', function () {
                self.hideModal('phiotp-confirm-overlay');
                pendingDelete = null;
            });

            $('#phiotp-confirm-delete').on('click', function () {
                if (!pendingDelete) return;

                var $btn = $(this);
                $btn.prop('disabled', true).text(phiotpManager.strings.deleting);

                var action = pendingDelete.type === 'artifact' ? 'delete_artifact' : 'delete_page';

                self.ajax(action, {
                    post_id: pendingDelete.id,
                    force: 1,
                }, function () {
                    $btn.prop('disabled', false).text(phiotpManager.strings.deleted);
                    self.toast(phiotpManager.strings.deleted, 'success');
                    self.hideModal('phiotp-confirm-overlay');

                    if (pendingDelete.$row.length) {
                        pendingDelete.$row.css({
                            'opacity': 0,
                            'transition': 'opacity 0.3s ease'
                        });
                        setTimeout(function () {
                            pendingDelete.$row.remove();
                        }, 300);
                    }

                    setTimeout(function () {
                        window.location.reload();
                    }, 1200);

                    pendingDelete = null;
                });
            });
        },

        bindImageUploads: function () {
            var self = this;

            function setupUploader(btnId, previewId, inputId) {
                var $btn = $('#' + btnId);
                var frame = null;

                $btn.on('click', function (e) {
                    e.preventDefault();

                    if (!frame) {
                        frame = wp.media({
                            title: phiotpManager.strings.selectImage,
                            button: { text: phiotpManager.strings.useImage },
                            multiple: false,
                            library: { type: 'image' }
                        });

                        frame.on('select', function () {
                            var attachment = frame.state().get('selection').first().toJSON();
                            $('#' + inputId).val(attachment.id);
                            $('#' + previewId).html(
                                $('<img>').attr({
                                    src: attachment.sizes && attachment.sizes.thumbnail
                                        ? attachment.sizes.thumbnail.url
                                        : attachment.url,
                                    alt: attachment.alt || ''
                                })
                            );
                        });
                    }

                    frame.open();
                });
            }

            setupUploader('phiotp-quick-image-btn', 'phiotp-quick-image-preview', 'phiotp-quick-thumbnail-id');
            setupUploader('phiotp-page-image-btn', 'phiotp-page-image-preview', 'phiotp-page-thumbnail-id');

            // Gallery meta box
            var galleryFrame = null;
            $(document).on('click', '#phiotp-add-gallery', function (e) {
                e.preventDefault();

                if (!galleryFrame) {
                    galleryFrame = wp.media({
                        title: 'Add Gallery Images',
                        button: { text: 'Add to Gallery' },
                        multiple: true,
                        library: { type: 'image' }
                    });

                    galleryFrame.on('select', function () {
                        var ids = [];
                        var attachments = galleryFrame.state().get('selection').toJSON();

                        var existing = $('#artifact_gallery_ids').val();
                        var existingArr = existing ? existing.split(',') : [];

                        attachments.forEach(function (att) {
                            if (existingArr.indexOf(att.id.toString()) === -1) {
                                existingArr.push(att.id.toString());
                            }
                            ids.push(att.id);
                        });

                        $('#artifact_gallery_ids').val(existingArr.join(','));
                        self.renderGalleryPreview(existingArr);
                    });
                }

                galleryFrame.open();
            });

            $(document).on('click', '#phiotp-clear-gallery', function () {
                $('#artifact_gallery_ids').val('');
                $('#phiotp-gallery-preview').empty();
            });

            $(document).on('click', '.phiotp-gallery-remove', function () {
                var $thumb = $(this).closest('.phiotp-gallery-thumb');
                var id = $thumb.data('id').toString();
                var ids = $('#artifact_gallery_ids').val().split(',').filter(function (v) {
                    return v !== id;
                });
                $('#artifact_gallery_ids').val(ids.join(','));
                $thumb.remove();
            });
        },

        renderGalleryPreview: function (ids) {
            var $preview = $('#phiotp-gallery-preview');
            $preview.empty();

            ids.forEach(function (id) {
                if (!id) return;
                $.post(ajaxurl, {
                    action: 'get-attachment',
                    id: id,
                    _wpnonce: phiotpManager.nonce,
                }, function (res) {
                    if (res && res.success) {
                        var $thumb = $(
                            '<div class="phiotp-gallery-thumb" data-id="' + id + '">' +
                            '<img src="' + (res.data.sizes.thumbnail ? res.data.sizes.thumbnail.url : res.data.url) + '" />' +
                            '<button type="button" class="phiotp-gallery-remove">&times;</button>' +
                            '</div>'
                        );
                        $preview.append($thumb);
                    }
                });
            });
        }
    };

    $(document).ready(function () {
        PM.init();
    });
})(jQuery);
