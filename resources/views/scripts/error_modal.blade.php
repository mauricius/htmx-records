<script>
    function showHtmlModal(html) {
        let page = document.createElement('html')
        page.innerHTML = html
        page.querySelectorAll('a').forEach(a =>
            a.setAttribute('target', '_top')
        )

        let modal = document.getElementById('htmx-error')

        if (typeof modal != 'undefined' && modal != null) {
            // Modal already exists.
            modal.innerHTML = ''
        } else {
            modal = document.createElement('dialog')
            modal.id = 'htmx-error'
            modal.style.margin = '50px'
            modal.style.width = 'calc(100% - 100px)'
            modal.style.height = 'calc(100% - 100px)'
            modal.style.borderRadius = '5px'
            modal.style.padding = '0px'
            modal.style.zIndex = '1000'
        }

        let iframe = document.createElement('iframe')
        iframe.style.backgroundColor = '#17161A'
        iframe.style.borderRadius = '5px'
        iframe.style.width = '100%'
        iframe.style.height = '100%'
        modal.appendChild(iframe)

        document.body.prepend(modal)
        document.body.style.overflow = 'hidden'
        iframe.contentWindow.document.open()
        iframe.contentWindow.document.write(page.outerHTML)
        iframe.contentWindow.document.close()

        // Close on click...
        modal.addEventListener('click', () => hideHtmlModal(modal))

        // Clean up on dialog close. This ensures that the modal dialog captures the escape
        // event first, so that dialog elements below it do not capture the event, before
        // we clean up and remove the modal from the DOM...
        modal.addEventListener('close', () => cleanupModal(modal))

        // Show the modal and focus it to ensure that the escape key works, otherwise it'll
        // be captured by the iframe, then blur so the modal focus ring isn't visible...
        modal.showModal()
        modal.focus()
        modal.blur()
    }

    function hideHtmlModal(modal) {
        modal.close()
    }

    function cleanupModal(modal) {
        modal.outerHTML = ''
        document.body.style.overflow = 'visible'
    }

    document.body.addEventListener('htmx:beforeSwap', function(evt) {
        if (evt.detail.xhr.status === 500) {
            evt.preventDefault();

            showHtmlModal(evt.detail.xhr.responseText);
        }
    });
</script>
