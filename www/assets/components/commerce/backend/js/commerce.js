window.Commerce = window.Commerce || {Currency: {}};
window.CommerceModules = window.CommerceModules || [];
document.addEventListener("DOMContentLoaded", function () {
    Commerce.container = document.querySelector('.commerce-container');
    // Add the CSS style that signifies that the javascript was loaded, so we can hide progressive stuff
    let style = document.createElement('style');
    style.type = 'text/css';
    if (style.styleSheet){
        style.styleSheet.cssText= '.commerce-hide-js { display: none !important; }';
    } else {
        style.appendChild(document.createTextNode('.commerce-hide-js { display: none !important; }'));
    }
    document.getElementsByTagName('head')[0].appendChild(style);

    Commerce.resizeContainer = function () {
        if (Commerce.container) {
            let headerHeight = document.body.className.indexOf('commerce_mv30') !== -1 ? 0 : 55;
            Commerce.container.style.height = (window.innerHeight - headerHeight) + 'px';
        }
        if (Commerce.Modal && Commerce.Modal.modal) {
            Commerce.Modal.modal.setAttribute('style', 'height: ' + (Commerce.Modal.modalTitle.offsetHeight + Commerce.Modal.modalContent.scrollHeight) + 'px;');
        }
    };

    if (Commerce.container) {
        window.addEventListener('resize', Commerce.resizeContainer);
        window.addEventListener('load', Commerce.resizeContainer);
        Commerce.resizeContainer();
    }

    // Initialise the different components
    Commerce.Request = new CommerceRequest();
    Commerce.Navigation = new CommerceNavigation();
    Commerce.Grid = new CommerceGrid();
    Commerce.Modal = new CommerceModal();
    Commerce.Fields = new CommerceFields();
    Commerce.ProductsTV = new CommerceProductsTV();
    Commerce.MatrixTV = new CommerceProductMatrixTV();
    Commerce.PricingTV = new CommerceProductPricingTV();

    Commerce.Modules = {};

    for (let i = 0; i < window.CommerceModules.length; i++) {
        let mod = window.CommerceModules[i],
            name = mod.name;
        try {
            let inst = mod.create(),
                onRender = mod.onRender ? function (dom) {
                    return (inst[mod.onRender].bind(inst))(dom);
                } : function (dom) { };
            Commerce.Modules[name] = {
                instance: inst,
                onRender: onRender,
            };
        }
        catch (e) {
            console.error(e);
        }
    }

    CommerceNavigation.initComponents(Commerce.container);
});

class CommerceGrid {
    constructor() {
        this.pendingXHR = undefined;
        this.init();
    }

    init() {
        const grids = document.querySelectorAll('.commerce-grid');
        this.initGrids(grids, this);
    }

    initGrids(grids, scope) {
        for (let i = 0; i < grids.length; i++) {
            const grid = grids[i];
            const form = grid.querySelector('form');
            const bottomToolbarItems = grid.querySelectorAll('.commerce-grid-toolbar-item-bottom');
            const topToolbar = grid.querySelector('.commerce-grid-toolbar');
            const bottomToolbar = grid.querySelector('.commerce-grid-bottom-toolbar');
            for (let i = 0; i < bottomToolbarItems.length; i++) {
                const bottomToolbarItem = bottomToolbarItems[i];
                const btmItemInput = bottomToolbarItem.querySelector('input');
                const replacement = document.createElement('input');

                bottomToolbar.appendChild(bottomToolbarItem);

                replacement.setAttribute('type', 'hidden');
                replacement.setAttribute('name', btmItemInput.getAttribute('name'));
                replacement.setAttribute('value', btmItemInput.value);
                replacement.setAttribute('id', `${btmItemInput.getAttribute('id')}-replacement`);
                topToolbar.insertBefore(replacement, topToolbar.firstChild);

                btmItemInput.addEventListener('input', () => {
                    replacement.value = btmItemInput.value;
                    scope.submitToolbarForm(grid.querySelector('form'));
                    //replacement.dispatchEvent(new Event('change')); // not sure if this is necesary, i think setting the value above may trigger this - jp
                });
            } // end for bottomToolbarItems

            let btmToolbarForm = bottomToolbar.closest('form');
            if (btmToolbarForm) {
                btmToolbarForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    scope.submitToolbarForm(grid.querySelector('form'));
                });
            }


            const gridSortFld = document.createElement('input');
            gridSortFld.setAttribute('type', 'hidden');
            gridSortFld.setAttribute('name', form.getAttribute('data-widget') + "[sortby]");
            topToolbar.insertBefore(gridSortFld, topToolbar.firstChild);
            const gridSortDirFld = document.createElement('input');
            gridSortDirFld.setAttribute('type', 'hidden');
            gridSortDirFld.setAttribute('name', form.getAttribute('data-widget') + "[sortdir]");
            topToolbar.insertBefore(gridSortDirFld, topToolbar.firstChild);


            const sortFields = grid.querySelectorAll('.commerce-grid-sortby');
            for (let j = 0; j < sortFields.length; j++) {
                let sortField = sortFields[j];

                sortField.addEventListener('change', () => {
                    gridSortFld.value = sortField.value;
                    scope.submitToolbarForm(form);
                });
            }
            const sortDirFields = grid.querySelectorAll('.commerce-grid-sortdir');
            for (let j = 0; j < sortDirFields.length; j++) {
                let sortDirField = sortDirFields[j];

                sortDirField.addEventListener('change', () => {
                    gridSortDirFld.value = sortDirField.value;
                    scope.submitToolbarForm(form);
                });
            }
        }

        // Watch out for changes to any of the filters in the grid toolbar
        for (let i = 0; i < grids.length; i++) {
            const grid = grids[i];
            grid.addEventListener('change', handleGridInputChange);
            grid.addEventListener('input', handleGridInputChange);
            grid.addEventListener('click', function (event) {
                if (event.target.matches('.commerce-grid-pagination a') || event.target.matches('.commerce-grid-pagination a i')) {
                    if (event.ctrlKey || event.metaKey) {
                        return true;
                    }

                    event.preventDefault();

                    let pageNum = event.target.getAttribute('data-page') || event.target.parentNode.getAttribute('data-page');
                    if (pageNum) {
                        grid.querySelector('.commerce-grid-page-input').value = pageNum;
                        scope.submitToolbarForm(grid.querySelector('form'));
                    }
                    return false;
                }
            });
        }

        function handleGridInputChange(event) {
            if (event.target.matches('.commerce-grid-toolbar input, .commerce-grid-toolbar select')) {
                const input = event.target;
                let form = input.closest('form');
                scope.submitToolbarForm(form);
            }
        }
    }

    submitToolbarForm(form) {
        const valueString = (function () {
            const params = [];
            for (let i = 0; i < form.elements.length; i++) {
                let e = form.elements[i];
                params.push(encodeURIComponent(e.name) + "=" + encodeURIComponent(e.value));
            }
            return params.join('&');
        })();

        const grid = form.closest('.commerce-grid');
        const rowContainer = grid.querySelector('.commerce-grid-row-container');

        rowContainer.classList.add('commerce-grid-loading');

        let that = this;
        new Promise(function (resolve, reject) {
            function reqListener() {
                resolve(this.responseText);
            }

            function reqError(err) {
                reject(err);
            }

            let oReq = new XMLHttpRequest();
            oReq.onload = reqListener;
            oReq.onerror = reqError;

            let url = form.getAttribute('action') || window.location.href;
            oReq.open('get', `${url}&${valueString}`, true);
            oReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            oReq.send();

            that.pendingXHR = oReq;
        }).then((response) => {
            that.pendingXHR = false;

            // Remove old rows
            const oldRows = rowContainer.querySelectorAll('.commerce-grid-row');
            for (let i = 0; i < oldRows.length; i++) oldRows[i].remove();

            // Remove loading mask
            rowContainer.classList.remove('commerce-grid-loading');

            // Parse the response
            const vdom = new DOMParser().parseFromString(response, "text/html");
            const newRows = vdom.querySelectorAll('.commerce-grid-row');
            if (newRows.length > 0) {
                // Insert the rows
                for (let i = 0; i < newRows.length; i++) rowContainer.appendChild(newRows[i]);

                const paginationContainer = grid.querySelector('.commerce-grid-pagination');
                paginationContainer.innerHTML = vdom.querySelector('.commerce-grid-pagination').innerHTML;

                const gridFooter = grid.querySelector('.commerce-grid-footer');
                gridFooter.innerHTML = vdom.querySelector('.commerce-grid-footer').innerHTML;
            }
            else {
                // Probably an error, so show it in an info box.
                let content = vdom.querySelectorAll('body > *');
                let infoBox = document.createElement('div');
                infoBox.className = 'c ui negative message';
                for (let i = 0; i < content.length; i++) {
                    infoBox.appendChild(content[i]);
                }
                let cell = document.createElement('td');
                cell.setAttribute('colspan', grid.querySelectorAll('thead th').length);
                cell.appendChild(infoBox);
                let row = document.createElement('tr');
                row.classList.add('commerce-grid-row');
                row.appendChild(cell);
                rowContainer.appendChild(row);
            }

        }).catch((error) => {
            if (console) console.error('Error updating grid contents from remote url', error);
        });
    } // end submitToolbarForm
} // end Class

class CommerceModal {
    constructor() {
        this.modalOpen = false;
        this.init();
    }

    init() {
        this.modalOverlay = document.getElementById('commerce-modal-overlay');
        if (!this.modalOverlay) {
            let tpl = document.getElementById('commerce-modal-template');
            if (tpl) {
                let el = document.createElement('div');
                el.innerHTML = tpl.innerHTML;
                document.body.appendChild(el);
                this.modalOverlay = document.getElementById('commerce-modal-overlay');
            }
        }
        this.modal = document.getElementById('commerce-modal');
        this.modalTitle = document.getElementById('commerce-modal-title');
        this.modalContent = document.getElementById('commerce-modal-content');
        this.modalContainers = document.querySelectorAll('.commerce-container, #commerce-modal, .commerce-productstv');

        //var modalHeight = modalTitle.offsetHeight + modalContent.offsetHeight;
        let that = this;

        this.lastFocus = false;
        this.modalOpen = false;

        for (let i = 0; i < this.modalContainers.length; i++) {
            const modalContainer = this.modalContainers[i];

            modalContainer.addEventListener('click', function (event) {
                let target = event.target.nodeName === 'A' || event.target.nodeName === 'BUTTON' ? event.target : event.target.parentNode;

                if (target.matches('.commerce-modal-close')) {
                    that.closeModal(event);
                    return;
                }

                if (event.ctrlKey || event.metaKey) {
                    return true;
                }

                if (target.matches('.commerce-ajax-modal')) {
                    event.preventDefault();

                    that.modal.classList.add('modal-loading');
                    const link = target.getAttribute('href'),
                        title = target.getAttribute('data-modal-title') || target.innerHTML,
                        opts = {};

                    if (target.getAttribute('data-modal-refresh-on-close')) {
                        opts.refreshOnClose = true;
                    }

                    if (target.matches('.batch-action')) {
                        opts.batchIds = that.getBatchSelections(target);
                        opts.includeParams = true;
                    }

                    that.loadLinkModal.bind(that)(link, title, opts);
                }

            });

            modalContainer.addEventListener('keydown', function (event) {
                if (!event.target.matches('.commerce-ajax-modal')) return true;

                if (event.keyCode === 32) {
                    const link = event.target.getAttribute('href'),
                        title = event.target.getAttribute('data-modal-title') || event.innerHTML;

                    that.loadLinkModal.bind(that)(link, title);
                }
            });

            modalContainer.addEventListener('submit', function (event) {
                if (!event.target.matches('.commerce-ajax-form')) return true;

                // If the user did a ctrl/cmd+click, let them use normal browser behaviour
                if (event.ctrlKey || event.metaKey) {
                    return true;
                }

                that.modal.classList.add('modal-loading');

                event.preventDefault();

                let formData = new FormData(event.target);
                formData = that.collateTranslations(event.target, formData);

                const link = event.target.getAttribute('action'),
                    data = formData,
                    title = event.target.getAttribute('data-modal-title') || this.innerHTML;

                new Promise(function (resolve, reject) {
                    function reqListener() {
                        resolve(this.responseText);
                    }

                    function reqError(err) {
                        reject(err);
                    }

                    let oReq = new XMLHttpRequest();
                    oReq.onload = reqListener;
                    oReq.onerror = reqError;

                    oReq.open('post', link, true);
                    oReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    oReq.send(data);
                }).then((response) => {
                    if (that._successCallback && response[0] === '{') {

                        try {
                            // Attempt to parse the JSON and feed it back into the callback
                            response = JSON.parse(response);
                            // Run the callback, and if it was successful, close the modal
                            if (that._successCallback(response) === true) {
                                that.closeModal.bind(that)();
                            }
                            // otherwise, update the modal
                            else {
                                that.openModal.bind(that)(response.html);
                            }
                        }
                        catch (e) {
                            console.error('Failure decoding JSON response or processing callback', e);
                        }
                    }
                    else {
                        that.openModal.bind(that)(response);
                    }
                }).catch((error) => (
                    console.error('uh oh', error)
                ));

            }); // end submit listener

        } // end for

        function restrictFocus(event) {
            if (that.modalOpen && !that.modal.contains(event.target)) {
                event.stopPropagation();
                that.modal.focus();
            }
        }

        this.modalOverlay.addEventListener('click', (event) => {
            if (event.target == that.modal.parentNode) {
                that.closeModal.bind(this)(event);
            }
        }, false);

        document.addEventListener('keydown', this.closeModalOnKeydown.bind(this)); // be careful if there are inputs in the modal

        const allNodes = document.querySelectorAll("*");
        for (let i = 0; i < allNodes.length; i++) {
            allNodes.item(i).addEventListener('focus', restrictFocus);
        }
    }

    collateTranslations(form, formData) {
        let tFieldObj = {},
            tFields = form.querySelectorAll('.c-translatable-field');

        if (tFields.length < 1) {
            return formData;
        }

        tFields.forEach(function (tField) {
            let lang = tField.dataset.lang,
                name = tField.dataset.name,
                langObj = {};

            if (typeof tFieldObj[name] === 'undefined') {
                tFieldObj[name] = {};
            }

            if (typeof tFieldObj[name][lang] === 'undefined') {
                tFieldObj[name][lang] = {};
            }
            tFieldObj[name][lang] = tField.value;

            // Cleanup the now unneeded translatable field from the form data
            formData.delete(tField.name);
        });

        // Add the collated translation values to the o.g. fields
        for (const [key, value] of Object.entries(tFieldObj)) {
            formData.set(key, JSON.stringify(value));
        }

        return formData;
    }

    getBatchSelections(target) {
        const ids = [];
        const grid = target.closest('.commerce-grid');
        const checkboxes = grid.querySelectorAll('.commerce-grid-checkbox');
        checkboxes.forEach((checkbox) => {
            if (checkbox.checked === true) {
                ids.push(checkbox.dataset.id);
            }
        });
        return ids;
    }

    loadLinkModal(link, title, modalOpts) {
        modalOpts = modalOpts || {};
        this.lastFocus = document.activeElement;
        this.openLoadingModal({
            title: title
        });
        let that = this;

        new Promise(function (resolve, reject) {
            function reqListener() {
                resolve(this.responseText);
            }

            function reqError(err) {
                reject(err);
            }

            let oReq = new XMLHttpRequest();
            oReq.onload = reqListener;
            oReq.onerror = reqError;

            // Format and add params to request if modalOpts.includeParams is set.
            let url = `${link}&_commerce_ajax=1`;
            if (modalOpts.includeParams) {
                let params = '';
                for (const [key, value] of Object.entries(modalOpts)) {
                    params += `&${key}=${value}`;
                }
                url = `${link}&_commerce_ajax=1${params}`;
            }
            oReq.open('get', url, true);
            oReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            oReq.send();
        }).then((response) => (
            that.openModal.bind(that)(response, modalOpts)
        ));
    }

    openLoadingModal(opts) {
        opts = opts || {};
        this.modalContent.innerHTML = '';
        this.modalOverlay.setAttribute('aria-hidden', 'false');
        this.modalOpen = true;
        this.modal.setAttribute('tabindex', '0');
        this.modal.focus();
        this.modal.classList.add('modal-loading');

        this.modalTitle.innerText = opts.loadingText || 'Loading...';
        this.setModalHeight();
    }

    openModal(response, opts) {
        opts = opts || {};
        this.modalContent.innerHTML = '';
        let range = document.createRange(),
            node = range.createContextualFragment(response);
        while (node.firstChild) {
            this.modalContent.appendChild(node.firstChild);
        }
        if (opts.successCallback) {
            this._successCallback = opts.successCallback;
        }
        if (opts.refreshOnClose) {
            this._refreshOnClose = true;
        }
        if (this._successCallback) {
            let form = this.modalContent.querySelector('form');
            if (form) {
                let returnData = document.createElement('input');
                returnData.type = 'hidden';
                returnData.name = '_returnData';
                returnData.value = '1';
                form.appendChild(returnData);
            }
        }
        this.modalOverlay.setAttribute('aria-hidden', 'false');
        this.modalOpen = true; // NOTE: consider hiding everything else from screen readers karl groves style
        this.modal.setAttribute('tabindex', '0');
        this.modal.focus();
        this.modal.classList.remove('modal-loading');

        let title = this.modalContent.querySelector('.commerce-section-header h3');
        if (title && title.innerText.length > 0) {
            this.modalTitle.innerText = title.innerText;
            title.remove();
        }

        // Set modal height so scrollbar and modal footer can be positioned properly
        this.setModalHeight();

        // Listen to changes for updating the height
        this.modal.addEventListener('change', function(event) {
            if (this.modal.contains(event.target)) {
                this.setModalHeight();
            }
        }.bind(this));

        // Initiate grids inside the modal
        let grids = this.modal.querySelectorAll('.commerce-grid');
        if (grids.length > 0) {
            Commerce.Grid.initGrids(grids, Commerce.Grid);
        }
        // Enhanced special field types in the modal
        Commerce.Fields.enhanceAll(this.modal);

        // Set modal height again after fields are enhanced
        this.setModalHeight();
        // Scroll the overlay to the top so the start of the modal is in view
        if (Element.prototype.hasOwnProperty('scrollTo')) {
            this.modalOverlay.scrollTo({top: 0});
        }

        // Resize the commerce container (which also includes the modal container) to ensure scrollability
        Commerce.resizeContainer();
    }

    // Reloads a form in the response into the same modal dom (keeping the layout)
    reloadModalForm(dom, response) {
        let formWidget = Commerce.Modal.modalContent.querySelector('.commerce-form-widget'),
            range = document.createRange(),
            node = range.createContextualFragment(response);

        formWidget.innerHTML = '';
        while (node.firstChild) {
            formWidget.appendChild(node.firstChild);
        }
        Commerce.Fields.enhanceAll(dom);
        dom.classList.remove('modal-loading');
        Commerce.resizeContainer();
    }

    setModalHeight() {
        this.modal.setAttribute('style', 'height: ' + (this.modalTitle.offsetHeight + this.modalContent.scrollHeight) + 'px;');
    }

    callback(id) {
        let data = {
            id: id,
        };
        if (this._successCallback) {
            if (this._successCallback(data) === true) {
                this.closeModal();
            }
        }
        else {
            alert('Oops, no callback specified. ID: ' + id);
        }
    }

    closeModalOnKeydown(event) {
        event = event || window.event;
        if (!this.modalOpen) {
            return;
        }

        let escape = false;
        if ("key" in event) {
            escape = event.key === "Escape" || event.key === "Esc";
        }
        else if (event.keyCode === 27) {
            escape = true;
        }

        if (escape) {
            this.closeModal();
        }
    }

    closeModal() {
        if (this._refreshOnClose) {
            Commerce.Navigation.refresh();
            this._refreshOnClose = false;
        }
        this._successCallback = false;
        this.modal.setAttribute('tabindex', '-1');
        this.modalOverlay.setAttribute('aria-hidden', 'true');
        this.modalContent.innerHTML = null;
        this.modalOpen = false;
        if (this.lastFocus) {
            this.lastFocus.focus();
        }

        // Refresh all grids on the page, as data may have changed in the modal
        let gridFilters = document.querySelectorAll('.commerce-grid form.commerce-grid-toolbar');
        for (let i = 0; i < gridFilters.length; i++) {
            Commerce.Grid.submitToolbarForm(gridFilters[i]);
        }
    }
}

class CommerceFields {
    constructor() {
        if (Commerce.container) {
            this.enhanceAll(Commerce.container);
        }
    }

    enhanceAll(dom) {
        this.enhanceTabbedForm(dom);
        this.enhanceCurrencyFields(dom);
        this.enhanceTaxRuleConditionFields(dom);
        this.enhanceSelectFields(dom);
        this.enhanceLanguageSelectFields(dom);
        this.enhanceTextAreaFields(dom);
        this.enhanceImageFields(dom);
        this.enhancePricingFields(dom);
    }

    enhanceTabbedForm(dom) {
        let tabHeaders = dom.querySelectorAll('.commerce-form-tab');

        if (tabHeaders.length > 1) {
            if (dom.querySelector('.commerce-tabbed-form')) {
                return;
            }

            let tabBar = document.createElement('div');
            tabBar.className = 'ui top tabular menu commerce-tabbed-form';

            for (let i = 0; i < tabHeaders.length; i++) {
                let tabHeader = tabHeaders[i],
                    id = tabHeader.getAttribute('id'),
                    title = tabHeader.getAttribute('data-tab-title');

                // Create the tab element (i.e. the title bit at the top) based on the id and title in the Tab field
                let tabEl = document.createElement('a');
                tabEl.setAttribute('id', 'tab-' + id + '-title');
                tabEl.setAttribute('href', window.location.pathname + window.location.search + '#' + id);
                tabEl.classList.add('item');
                tabEl.setAttribute('data-target', 'tab-' + id);
                tabEl.innerText = title;

                // Handle clicks on the tab header by switching out an active class on the tab bar + content
                tabEl.addEventListener('click', (event) => {
                    event.preventDefault();

                    // Remove previously selected items
                    tabBar.querySelector('.active').classList.remove('active');
                    dom.querySelector('section.tab-content.active').classList.remove('active');

                    // Mark current tab as active
                    tabEl.classList.add('active');
                    let target = document.getElementById('tab-' + id);
                    target.classList.add('active');

                    // If we're in a modal window, re-set the height
                    if (Commerce.Modal.modalOpen) {
                        Commerce.Modal.modal.setAttribute('style', 'height: ' + (Commerce.Modal.modalTitle.offsetHeight + Commerce.Modal.modalContent.scrollHeight) + 'px;');
                    }
                });

                // Always activate the first tab @todo Remember state or support hashes in the url
                if (i === 0) {
                    tabEl.classList.add('active');
                }

                // Add the tab title to our new tab bar
                tabBar.appendChild(tabEl);

                // Create the tab content section
                let tabContent = document.createElement('section');
                tabContent.className = 'ui section tab-content';
                tabContent.setAttribute('id', 'tab-' + id);

                // Activate if first tab
                if (i === 0) {
                    tabContent.classList.add('active');
                }


                // Move all the elements following the tab header into the tab content
                let nextSib = tabHeader.nextElementSibling;
                while (nextSib) {
                    if (!nextSib.classList.contains('field')) {
                        break;
                    }
                    let current = nextSib;
                    nextSib = nextSib.nextElementSibling;
                    tabContent.appendChild(current);
                }

                // Insert the tab content immediately after the tabHeader
                tabHeader.parentNode.insertBefore(tabContent, tabHeader.nextSibling);
            }

            // Insert the tabbar before the first tab header
            let first = tabHeaders[0];
            first.parentNode.insertBefore(tabBar, first);

            // Remove all the tab fields as we have a nice tab bar now
            for (let i = 0; i < tabHeaders.length; i++) {
                tabHeaders[i].remove();
            }

            // Make sure the modal, if we're in a modal, is the right height
            if (Commerce.Modal.modalOpen) {
                Commerce.Modal.modal.setAttribute('style', 'height: ' + (Commerce.Modal.modalTitle.offsetHeight + Commerce.Modal.modalContent.scrollHeight) + 'px;');
            }
        }
    }

    enhanceDateTimeFields(dom) {
        let fields = dom.querySelectorAll('.commerce-field-combined-datetime');
        for (let i = 0; i < fields.length; i++) {
            this.enhanceDateTimeField(fields[i]);
        }
    }

    enhanceDateTimeField(fld) {
        // Prevent double initialisations
        if (fld.getAttribute('hidden')) {
            return;
        }
        // Hide the original field, this will hold the raw numeric timestamp
        fld.setAttribute('hidden', 'true');

        // Create a wrapper; this will hold the date + time + timezone offset
        let fieldWrapper = document.createElement('div');
        fieldWrapper.classList.add('commerce-field-cdt-wrapper');

        // Copy the classes to help with making it look the same
        Array.from(fld.classList).forEach(function(cls) {
            if (cls === 'commerce-field-combined-datetime') {
                return;
            }
            fieldWrapper.classList.add(cls);
        });

        // Create a new date field
        let dateField = document.createElement('input');
        dateField.setAttribute('type', 'text');
        dateField.setAttribute('placeholder', 'yyyy-mm-dd');
        dateField.classList.add('commerce-field-cdt-date');
        dateField.addEventListener('change', updateUTCValue);

        // Create a new time field
        let timeField = document.createElement('input');
        timeField.setAttribute('type', 'time');
        timeField.setAttribute('pattern', '[0-9]{2}:[0-9]{2}');
        timeField.classList.add('commerce-field-cdt-time');
        timeField.addEventListener('change', updateUTCValue);

        // Add an indication of the time offset
        let offsetDisplay = document.createElement('div');
        offsetDisplay.classList.add('commerce-field-cdt-offset');
        offsetDisplay.innerText = getOffsetText();

        // Build the DOM
        fieldWrapper.appendChild(dateField);
        fieldWrapper.appendChild(timeField);
        fieldWrapper.appendChild(offsetDisplay);
        fld.parentNode.insertBefore(fieldWrapper, fld);

        // Set the current value to the date and time fields
        let currentValue = parseInt(fld.value);
        if (currentValue !== 0 && !isNaN(currentValue)) {
            let currentDate = new Date();
            currentDate.setTime(currentValue * 1000);
            dateField.value = getDateString(currentDate);
            timeField.value = getTimeString(currentDate);
        }

        // enhance the date field


        const datepicker = new TheDatepicker.Datepicker(dateField);
        datepicker.options.setMinDate('-5 years');
        datepicker.options.setMaxDate('+5 years');
        datepicker.options.setInputFormat('Y-m-d');
        datepicker.options.setShowDeselectButton(false);
        datepicker.options.setDaysOutOfMonthVisible(true);
        datepicker.options.setAnimateMonthChange(false);
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Monday, MODx.lang.monday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Tuesday, MODx.lang.tuesday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Wednesday, MODx.lang.wednesday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Thursday, MODx.lang.thursday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Friday, MODx.lang.friday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Saturday, MODx.lang.saturday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekTranslation(TheDatepicker.DayOfWeek.Sunday, MODx.lang.sunday.substring(0, 2));
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Monday, MODx.lang.monday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Tuesday, MODx.lang.tuesday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Wednesday, MODx.lang.wednesday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Thursday, MODx.lang.thursday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Friday, MODx.lang.friday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Saturday, MODx.lang.saturday);
        datepicker.options.translator.setDayOfWeekFullTranslation(TheDatepicker.DayOfWeek.Sunday, MODx.lang.sunday);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.January, MODx.lang.january);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.February, MODx.lang.february);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.March, MODx.lang.march);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.April, MODx.lang.april);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.May, MODx.lang.may);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.June, MODx.lang.june);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.July, MODx.lang.july);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.August, MODx.lang.august);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.September, MODx.lang.september);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.October, MODx.lang.october);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.November, MODx.lang.november);
        datepicker.options.translator.setMonthTranslation(TheDatepicker.Month.December, MODx.lang.december);
        datepicker.render();

        /**
         * Called when the value changes on the date or time field
         *
         * Processes all values, creates a new Date object with it, and stores the updated UTC timestamp in the
         * (now hidden) field.
         */
        function updateUTCValue() {
            let dateVal = dateField.value,
                timeVal = timeField.value,
                date = new Date();

            dateVal = dateVal.split('-');
            timeVal = timeVal.split(':');

            let year = parseInt(dateVal[0]),
                month = parseInt(dateVal[1]) - 1, // 0-based index for months, obviously
                day = parseInt(dateVal[2]);

            date.setFullYear(year, month, day);
            if (timeVal.length >= 2) {
                date.setHours(parseInt(timeVal[0]));
                date.setMinutes(parseInt(timeVal[1]));
            }
            else {
                timeField.value = getTimeString(date);
            }

            fld.value = parseInt(date.getTime() / 1000);

            // fire change event
            if ("createEvent" in document) {
                let evt = document.createEvent("HTMLEvents");
                evt.initEvent("change", false, true);
                fld.dispatchEvent(evt);
            }
            else {
                fld.fireEvent("onchange");
            }
        }

        /**
         * Creates a string like "+01:00" or "-05:00" as an indication of the timezone offset that is applied.
         *
         * @returns {string}
         */
        function getOffsetText() {
            let now = new Date(),
                offsetMinutes = now.getTimezoneOffset(),
                offsetMinutesModulus = Math.abs(offsetMinutes) % 60,
                offsetMinutesFmt = offsetMinutesModulus < 10 ? "0" + offsetMinutesModulus : "" + offsetMinutesModulus,
                offsetHours = Math.abs(offsetMinutes / 60),
                offsetHoursFmt = offsetHours < 10 ? "0" + offsetHours : "" + offsetHours,
                offsetTextPlusOrMinus = offsetMinutes < 0 ? '+' : '-'; // offsetMinutes is the opposite: for +1:00, offsetMinutes is -60, so we flip +/-
            return offsetTextPlusOrMinus + offsetHoursFmt + ':' + offsetMinutesFmt;
        }

        /**
         * Creates a HH:mm time string from a Date instance
         *
         * @param {Date} date
         * @returns {string}
         */
        function getTimeString(date) {
            let hours = date.getHours(),
                minutes = date.getMinutes();
            hours = hours < 10 ? '0' + hours : hours;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            return hours + ':' + minutes;
        }

        /**
         * Creates a YYYY-mm-dd date string from a Date instance
         *
         * @param {Date} date
         * @returns {string}
         */
        function getDateString(date) {
            let year = date.getFullYear(),
                month = date.getMonth() + 1,
                day = date.getDate();

            month = month < 10 ? '0' + month : month;
            day = day < 10 ? '0' + day : day;

            return year + '-' + month + '-' + day;
        }

    }

    enhanceCurrencyFields(dom, currency) {
        currency = currency || Commerce.Currency || {
            'subunits': 2,
            'decimal_point': '..',
            'thousands_separator': ',',
            'prefix': '',
            'suffix': '',
        };
        let currencyFields = dom.querySelectorAll('.commerce-field-currency');
        for (let i = 0; i < currencyFields.length; i++) {
            const fld = currencyFields[i];
            this.enhanceCurrencyField(fld, currency);
        }
    }

    enhanceCurrencyField(fld, currency) {
        // Prevent double initialisations
        if (fld.getAttribute('hidden')) {
            return;
        }

        let precision = currency.subunits,
            decimalsSep = currency.decimal_point,
            thousandsSep = currency.thousands_separator,
            currencyPrefix = currency.prefix,
            currencySuffix = currency.suffix;

        // Hide the original field, this will hold the raw numeric value
        fld.setAttribute('hidden', 'true');

        // Create a new field with type text that will hold the formatted/masked value
        let replacement = document.createElement('input');
        replacement.setAttribute('type', 'text');
        replacement.setAttribute('id', fld.getAttribute('id') + '-enhanced');
        replacement.value = mask(fld.value || '0');

        // When the replacement field is focused, hide the replacement and show the original field
        replacement.addEventListener('focus', function () {
            replacement.setAttribute('hidden', 'true');
            fld.removeAttribute('hidden');
            setTimeout(function () {
                fld.focus();
            }, 0);
        });
        // On blur, update the masked replacement field, show it, and hide the original field
        fld.addEventListener('blur', function () {
            replacement.value = mask(fld.value || '0');
            replacement.removeAttribute('hidden');
            fld.setAttribute('hidden', 'true');
        });
        // On keyup, update the hidden field too
        fld.addEventListener('keyup', function () {
            let value = fld.value;
            value = unmask(value);
            replacement.value = mask(value || '0');
            if (value != fld.value) {
                fld.value = value;
            }
        });

        // Insert the new field in the same position as the original field
        fld.parentNode.insertBefore(replacement, fld);


        function unmask(value) {
            let isNegative = value.indexOf("-") !== -1;
            value = value.replace(/\D/g, "");
            if (isNegative) {
                value = "-" + value;
            }
            value = parseInt(value);
            if (isNaN(value)) {
                value = '';
            }
            return value + '';
        }

        function mask(value) {
            let negative = (value.indexOf("-") > -1) ? "-" : "",
                onlyNumbers = value.replace(/[^0-9]/g, ""),
                integerPart = onlyNumbers.slice(0, onlyNumbers.length - precision),
                newValue,
                decimalPart,
                leadingZeros;

            if (parseInt(onlyNumbers) === 0) {
                return '';
            }

            // remove initial zeros
            integerPart = integerPart.replace(/^0*/g, "");
            // put settings.thousands every 3 chars
            integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep);
            if (integerPart === "") {
                integerPart = "0";
            }
            newValue = negative + integerPart;

            if (precision > 0) {
                decimalPart = onlyNumbers.slice(onlyNumbers.length - precision);
                leadingZeros = new Array((precision + 1) - decimalPart.length).join('0');
                newValue += decimalsSep + leadingZeros + decimalPart;
            }

            let operator = "";
            if (newValue.indexOf("-") > -1) {
                newValue = newValue.replace("-", "");
                operator = "-";
            }
            return operator + currencyPrefix + newValue + currencySuffix;
        }
    }

    enhanceTaxRuleConditionFields(dom) {
        let taxRuleFields = dom.querySelectorAll('.commerce-field-taxrulecondition');

        for (let i = 0; i < taxRuleFields.length; i++) {
            const fld = taxRuleFields[i];

            let rows = fld.querySelectorAll('.field-item-row'),
                emptyVisible = false;
            for (let i2 = 0; i2 < rows.length; i2++) {
                let row = rows[i2],
                    select = row.querySelector('select');

                select.addEventListener('change', updateFieldVisibility);
                updateFieldVisibility.apply(select);
                if (!emptyVisible && select.selectedIndex === 0 && row.style.display !== 'block') {
                    row.style.display = 'block';
                    emptyVisible = true;
                }
            }

        }

        function updateFieldVisibility() {
            let opt = this.options[this.selectedIndex],
                row = this.closest('.field-item-row');
            if (opt) {
                let show = opt.getAttribute('data-show-value');
                if (show == 'true') {
                    row.querySelector('.condition-value').style.display = 'block';
                }
                else {
                    row.querySelector('.condition-value').style.display = 'none';
                }

                // Handle showing the right rows only so that there's always a single empty row at the endd
                if (row.nextElementSibling) {
                    let nextRow = row.nextElementSibling,
                        nextSelect = nextRow.querySelector('select');
                    if (opt.value === '') {
                        if (nextSelect.selectedIndex === 0) {
                            nextRow.style.display = 'none';
                            if (row.previousElementSibling) {
                                row.style.display = 'none';
                            }
                        }
                    }
                    else {
                        nextRow.style.display = 'block';
                    }
                }
            }
        }
    }

    enhancePricingFields(dom, valueCallback) {
        let pricingFields = dom.querySelectorAll('.commerce-field-pricing');

        for (let i = 0; i < pricingFields.length; i++) {
            this.enhancePricingField(pricingFields[i], valueCallback);
        }
    }

    enhancePricingField(fld, valueCallback) {
        valueCallback = valueCallback ? valueCallback: function(value, currency) { };
        if (fld.hasAttribute('data-enhanced')) {
            return;
        }
        fld.setAttribute('data-enhanced', true);

        const Fields = this;

        let currency = JSON.parse(fld.getAttribute('data-currency')),
            valueField = fld.querySelector('.c-pricing-value'),
            priceTypes = JSON.parse(fld.getAttribute('data-price-types')),
            priceTypesContainer = fld.querySelector('.c-pricing'),
            regularPriceInput = fld.querySelector('.c-price-type--regular-price'),
            addButtons = fld.querySelectorAll('.c-pricing-add--btn');

        Fields.enhanceCurrencyField(regularPriceInput, currency);
        regularPriceInput.addEventListener('change', updateValue);

        priceTypes.forEach(function(priceType) {
            let pt = buildPriceType(priceType);
            priceTypesContainer.appendChild(pt);
        });

        updateValue();

        let drake = dragula([priceTypesContainer], {
            moves: function (el, container, handle) {
                return handle.classList.contains('c-price-type--sort') || handle.parentNode.classList.contains('c-price-type--sort');
            }
        });
        drake.on('drop', function() {
            // We use a timeout here to let dragula place it in the DOM first
            setTimeout(updateValue, 100);
        });

        Commerce.resizeContainer();

        addButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                let priceType = {
                    fields_repeat: btn.getAttribute('data-fields-repeat') === '1',
                    data: btn.getAttribute('data-fields-repeat') === '1' ? '[]' : '{}',
                    type: btn.getAttribute('data-type'),
                    title: btn.getAttribute('data-title'),
                    template: btn.getAttribute('data-template')
                };

                let built = buildPriceType(priceType);
                priceTypesContainer.appendChild(built);
                updateValue();
            });
        });


        /**
         * Given a priceType node (.c-price-type), this fetches all values (including those for repeated price types)
         * and writes the JSON value to the data-value attribute of the priceType.
         *
         * @param priceType
         */
        function updatePriceTypeValue(priceType) {
            let newData = {};

            if (priceType.getAttribute('data-repeats')) {
                newData = [];

                priceType.querySelectorAll('.c-price-type--fields').forEach(function(field) {
                    newData.push(extractDataFromInputs(field));
                });
            }
            else {
                newData = extractDataFromInputs(priceType.querySelector('.c-price-type--fields'));
            }

            priceType.setAttribute('data-value', JSON.stringify(newData));

            updateValue();
        }

        /**
         * Given a field wrapper node (i.e. the .c-price-type--fields wrapper, which may exist multiple times
         * in a price type that repeats), it returns a data object with the key => value pairs for all inputs
         * with a data-name attribute.
         *
         * @param wrapper
         */
        function extractDataFromInputs(wrapper) {
            let data = {};
            wrapper.querySelectorAll('input, select').forEach(function(input) {
                let name = input.getAttribute('data-name'),
                    value = input.value;
                if (!name) {
                    return;
                }

                if (input.classList.contains('c-price-type--number')) {
                    value = parseInt(value);
                }
                else if (input.classList.contains('c-price-type--percentage')) {
                    value = parseFloat(value).toFixed(4);
                }
                else if (input.classList.contains('c-price-type--datetime')) {
                    value = parseInt(value);
                }
                else if (input.classList.contains('c-price-type--select')) {
                    value = input.options[input.selectedIndex].value;
                }

                data[name] = value;
            });
            return data;
        }

        /**
         * Loops over all price types in the DOM to get their type and data, to then save into the hidden
         * valueField (per currency) so it is persisted when the product is saved.
         */
        function updateValue() {
            let usedTypes = [],
                value = {
                regular_price: regularPriceInput.value,
                price_types: [],
            };
            priceTypesContainer.childNodes.forEach(function(priceType) {
                let typeName = priceType.getAttribute('data-price-type'),
                    ptv = {
                    type: typeName,
                    data: priceType.getAttribute('data-value')
                };

                value.price_types.push(ptv);
                usedTypes.push(typeName);
            });

            addButtons.forEach(function(btn) {
                if (btn.getAttribute('data-allow-multiple') !== '1') {
                    let typeName = btn.getAttribute('data-type');
                    btn.style.display = usedTypes.indexOf(typeName) >= 0 ? 'none' : 'initial';
                }
            });

            valueField.value = JSON.stringify(value);

            if (valueCallback) {
                valueCallback(valueField.value, currency);
            }

            Commerce.resizeContainer();
        }

        /**
         * Builds out the dom nodes for a price type.
         *
         * The priceType object should contain:
         * - data: a JSON-encoded value object or array
         * - type: the PHP class name
         * - title: the name/title of the price type
         * - fields_repeat: boolean indicating if this is a repeating field or not
         * - template: a valid HTML string template for the fields portion
         *
         * The priceType.data is either an object for non-repeating price types, like Simple: {"amount":1234}, or it is an
         * array for repeating price types, like Quantity: [{"amount":1234,"min":5","max":10}]
         *
         * Template is pre-rendered HTML for how the fields in the price type are built. It should have `data-name`
         * attributes that match the keys in the provided data.
         *
         * @param {object} priceType
         * @returns {HTMLElement}
         */
        function buildPriceType(priceType) {
            let value = priceType.data ? JSON.parse(priceType.data) : {},
                template = priceType.template;

            let pt = document.createElement('li');
            pt.classList.add('c-price-type');
            pt.setAttribute('data-value', priceType.data);
            pt.setAttribute('data-price-type', priceType.type);

            let header = document.createElement('h5');
            header.classList.add('c-price-type--header');
            let sortHandle = document.createElement('i');
            sortHandle.className = 'c-price-type--sort icon icon-bars';
            header.appendChild(sortHandle);
            let headerText = document.createElement('span');
            headerText.classList.add('c-price-type--header-text');
            headerText.innerText = priceType.title;
            header.appendChild(headerText);
            let deleteBtn = document.createElement('button');
            deleteBtn.className = 'c-price-type--delete ui tiny button icon';
            deleteBtn.setAttribute('title', 'Remove price type');
            deleteBtn.setAttribute('type', 'button');
            deleteBtn.addEventListener('click', deletePriceType);
            let deleteBtnIcon = document.createElement('i');
            deleteBtnIcon.className = 'icon icon-trash';
            deleteBtn.appendChild(deleteBtnIcon);
            header.appendChild(deleteBtn);
            pt.appendChild(header);

            if (priceType.fields_repeat) {
                pt.setAttribute('data-repeats', true);

                let ptgroup = document.createElement('div');
                ptgroup.classList.add('c-price-type--group');

                if (Array.isArray(value) && value.length > 0) {
                    value.forEach(function (v) {
                        ptgroup.appendChild(renderRow(template, v, currency));
                    });
                }
                else {
                    // insert an empty row
                    ptgroup.appendChild(renderRow(template, {}, currency));
                }

                let addRowBtn = document.createElement('button');
                addRowBtn.className = 'c-price-type--add-row ui small button';
                addRowBtn.setAttribute('type', 'button');
                addRowBtn.innerText = 'Add a row';
                addRowBtn.addEventListener('click', function() {
                    ptgroup.insertBefore(renderRow(template, {}, currency), addRowBtn);
                    updateValue();
                });
                ptgroup.appendChild(addRowBtn);

                pt.appendChild(ptgroup);
            }
            else {
                let ptc = document.createElement('div');
                ptc.classList.add('c-price-type--fields');
                renderFields(ptc, template, value, currency);
                pt.appendChild(ptc);
            }
            return pt;
        }

        /**
         * Given a field template, a data object, and a currency object, this will render a complete row for
         * repeating price types, including adding the data to the fields (if set), and a delete button.
         *
         * @param {string} fieldTemplate
         * @param {object} data
         * @param {object} currency
         * @returns {HTMLElement}
         */
        function renderRow(fieldTemplate, data, currency) {
            let fieldsRow = document.createElement('div');
            fieldsRow.classList.add('c-price-type--fields');
            renderFields(fieldsRow, fieldTemplate, data, currency);

            // Add delete row button
            let delBtn = document.createElement('button');
            delBtn.className = 'c-price-type--delete-row ui small icon button';
            delBtn.setAttribute('title', 'Delete row');
            delBtn.setAttribute('type', 'button');
            delBtn.addEventListener('click', deletePriceTypeGroup);

            let delBtnIcon = document.createElement('i');
            delBtnIcon.className = 'icon icon-trash';
            delBtn.appendChild(delBtnIcon);
            fieldsRow.appendChild(delBtn);
            return fieldsRow;
        }

        /**
         * Given a node target that the processed DOM should be added to, this will process the string html template,
         * adding in the values provided in the data object, and enhancing currency fields.
         *
         * @param target
         * @param {string} html
         * @param {object} data
         * @param {object} currency
         */
        function renderFields(target, html, data, currency) {
            let range = document.createRange(),
                node = range.createContextualFragment(html);

            let inputs = node.querySelectorAll('input, select');
            inputs.forEach(function(input) {
                let inputName = input.getAttribute('data-name');
                if (data.hasOwnProperty(inputName)) {
                    input.value = data[inputName];
                }
                input.addEventListener('change', function() {
                    updatePriceTypeValue(this.closest('.c-price-type'));
                });

                if (input.classList.contains('c-price-type--currency')) {
                    Fields.enhanceCurrencyField(input, currency);
                }
                if (input.classList.contains('c-price-type--datetime')) {
                    Fields.enhanceDateTimeField(input);
                }
            });

            while (node.firstChild) {
                target.appendChild(node.firstChild);
            }
        }

        function deletePriceType() {
            let priceType = this.closest('.c-price-type');
            if (priceType && priceType.parentNode) {
                priceType.parentNode.removeChild(priceType);
            }
            updateValue();
            return false;
        }

        function deletePriceTypeGroup() {
            let group = this.closest('.c-price-type--fields'),
                priceType = group.closest('.c-price-type');
            if (group && group.parentNode) {
                group.parentNode.removeChild(group);
            }
            updatePriceTypeValue(priceType);
            return false;
        }
    }

    enhanceSelectFields(dom) {
        let that = this,
            selects = dom.querySelectorAll('select.enhanced-dropdown');

        if (selects.length > 0) {
            new Choices('select.enhanced-dropdown', {
                removeItemButton: true,
                shouldSort: false
            });
            selects.forEach(function(select) {
                // Prevent select fields breaking modal rendering
                select.addEventListener('hideDropdown', function(event) {
                    Commerce.resizeContainer();
                })

                if (select.hasAttribute('data-onchange')) {
                    select.addEventListener('change', function(event) {
                        that.sendKeyOnChange(dom, event.target);
                    }, false);
                }

                // Extra events could be added here as needed.
                // e.g. if (select.hasAttribute('data-oneventnamehere')) {...
            });
        }
    }

    loadRTE(field) {
        if (MODx.config.use_editor > 0 && ['Redactor', 'TinyMCE RTE'].includes(MODx.config.which_editor)) {
            // Check if on a resource. Don't load if resource "Rich Text" option is disabled.
            const richTextCheckbox = document.getElementById('modx-resource-richtext');
            if (richTextCheckbox && !richTextCheckbox.checked) {
                return;
            }

            // Check if this is a translatable field and adapt layout
            let translatable;
            if (field.classList.contains('c-translatable-field')) {
                translatable = field.closest('.c-translatable');
                translatable.style['margin-top'] = '35px';
                translatable.querySelector('.choices').style.top = '-35px';
            }
            switch (MODx.config.which_editor) {
                case 'Redactor':
                    MODx.loadRTE(field.getAttribute('id'));
                    new ResizeObserver(() => {
                        Commerce.resizeContainer();
                    }).observe(field.parentElement);
                    break;
                case 'TinyMCE RTE':
                    if (translatable) {
                        // When switching languages, make sure the previous editor instance is removed
                        tinymce.editors.forEach(function(editor) {
                            if (editor.targetElm === field) {
                                editor.remove();
                            }
                        });
                        translatable.style['min-height'] = '238px';
                    }
                    // Hardcoding heights before render prevents visible resizing glitches with the new TinyMCE.
                    field.style['min-height'] = '238px';
                    let config = TinyMCERTE.editorConfig;
                    config['setup'] = function(editor) {
                        editor.on('ResizeEditor', () => {
                            Commerce.resizeContainer();
                        });
                    }
                    config['height'] = '238';
                    tinymce.init(config);
                    tinymce.execCommand('mceAddEditor', false, field);
                    break;
            }
        }
    }

    getRichTextClassNames() {
        let setting = MODx.config['commerce.enable_rte_textarea'];
        if (typeof setting !== 'undefined' && setting.length > 0) {
            return setting.split(',');
        }
        return [];
    }

    enhanceLanguageSelectFields(dom) {
        let selects = dom.querySelectorAll('select.c-language-select');
        let langSelects = [];
        if (selects.length > 0) {
            selects.forEach((select) => {
                langSelects.push(new Choices(select, {
                    removeItemButton: false,
                    searchEnabled: false,
                    shouldSort: false,
                    allowHTML: true,
                    callbackOnCreateTemplates: function(template) {
                        let classNames = this.config.classNames;
                        return {
                            item: (data) => {
                                return template(`
                                    <div class="${classNames.item} ${classNames.itemSelectable}" data-item data-id="${data.id}" data-value="${data.value}">
                                        <span class="fi fi-${data.label}"></span>&nbsp; ${data.value}&nbsp;&nbsp;
                                    </div>
                                `);
                            },
                            choice: (data) => {
                                return template(`
                                    <div class="${classNames.item} ${classNames.itemChoice} ${classNames.itemSelectable}" data-choice data-choice-selectable data-id="${data.id}" data-value="${data.value}">
                                        <span class="fi fi-${data.label}"></span>&nbsp; ${data.value}&nbsp;&nbsp;
                                    </div>
                                `);
                            },
                        };
                    }
                }));
                select.addEventListener('change', (e) => {
                    let fields = dom.querySelectorAll('.c-translatable-field');
                    fields.forEach((field) => {
                        let container = field.closest('.c-translatable-field-container');
                        let parts = field.name.split('_');
                        if (parts.pop() === e.target.value) {
                            container.classList.remove('hidden');
                            if (field.type === 'textarea') {
                                let RTEClasses = CommerceFields.prototype.getRichTextClassNames();
                                RTEClasses.forEach((RTEClass) => {
                                    if (field.classList.contains(RTEClass)) {
                                        CommerceFields.prototype.loadRTE(field);
                                    }
                                })
                            }
                            container.firstElementChild.classList.add('animate');
                        }
                        else {
                            container.classList.add('hidden');
                            container.firstElementChild.classList.remove('animate');
                        }
                    });

                    // Set all other language selects in the form to the new lanuage.
                    langSelects.forEach((langSelect) => {
                        langSelect.setValueByChoice(e.target.value);
                    });
                });
            });
        }
    }

    enhanceTextAreaFields(dom) {
        let classes = CommerceFields.prototype.getRichTextClassNames();
        classes.forEach(function (fieldClass) {
            let field = dom.querySelector('textarea.' + fieldClass);
            if (field) {
                CommerceFields.prototype.loadRTE(field);
            }
        });
    }

    enhanceImageFields(dom) {
        let imageFields = dom.querySelectorAll('.commerce-image-field');

        for (let i = 0; i < imageFields.length; i++) {
            const fld = imageFields[i];

            if (fld.classList.contains('js-enhanced')) {
                continue;
            }

            fld.classList.add('js-enhanced');
            fld.querySelector('.commerce-image-select').addEventListener('click', selectImageFromBrowser);
            fld.querySelector('.commerce-image-url').addEventListener('click', enterImageUrl);
            fld.querySelector('.commerce-image-delete').addEventListener('click', deleteImage);

            let preview = fld.querySelector('.commerce-image-field-preview img');
            preview.addEventListener('load', triggerChangeFromPreview);
            preview.addEventListener('error', triggerChangeFromPreview);
            if (fld.querySelector('.commerce-image-field-value').value == '') {
                fld.querySelector('.commerce-image-delete').style.display = 'none';
            }
        }

        function triggerChangeFromPreview() {
            let wrap = this.closest('.commerce-image-field'),
                hidden = wrap.querySelector('.commerce-image-field-value');
            if (hidden) {
                triggerChange(hidden);
            }
        }

        function triggerChange(fld) {
            if ("createEvent" in document) {
                let evt = document.createEvent("HTMLEvents");
                evt.initEvent("change", false, true);
                fld.dispatchEvent(evt);
            }
            else {
                fld.fireEvent("onchange");
            }
            Commerce.resizeContainer();
        }

        function selectImageFromBrowser() {
            let fld = this.closest('.commerce-image-field');
            let fileBrowser = MODx.load({
                xtype: 'modx-browser',
                id: Ext.id(),
                multiple: true,
                listeners: {
                    select: selectImageCallback(fld)
                },
                allowedFileTypes: Commerce.Config && Commerce.Config.media ? Commerce.Config.media.image_types : 'jpg,jpeg,png,gif,psd,ico,bmp,tiff,svg,svgz,webp,avif',
                hideFiles: true,
                source: Commerce.Config && Commerce.Config.media ? Commerce.Config.media.source : undefined,
                openTo: Commerce.Config && Commerce.Config.media ? Commerce.Config.media.base_url : undefined,
            });
            if (Commerce.Config && Commerce.Config.media) {
                fileBrowser.setSource(Commerce.Config.media.source);
            }
            fileBrowser.show();
        }

        function selectImageCallback(fld) {
            return function(imageData) {
                let url = imageData.fullRelativeUrl,
                    thumbUrl = MODx.config.connectors_url + 'system/phpthumb.php?src=' + url + '&h=200',
                    previewDom = fld.querySelector('.commerce-image-field-preview img'),
                    valueFld = fld.querySelector('.commerce-image-field-value'),
                    deleteBtn = fld.querySelector('.commerce-image-delete');

                valueFld.value = url;
                previewDom.setAttribute('src', thumbUrl);
                previewDom.style.display = 'initial';
                deleteBtn.style.display = 'initial';
                triggerChange(valueFld);
            };
        }

        function enterImageUrl() {
            let fld = this.closest('.commerce-image-field');
            let result = window.prompt(fld.getAttribute('data-url-prompt'));
            result = result.trim();
            if (result !== '') {
                let url = result,
                    thumbUrl = MODx.config.connectors_url + 'system/phpthumb.php?src=' + encodeURIComponent(url) + '&h=200',
                    previewDom = fld.querySelector('.commerce-image-field-preview img'),
                    valueFld = fld.querySelector('.commerce-image-field-value'),
                    deleteBtn = fld.querySelector('.commerce-image-delete');

                valueFld.value = url;
                previewDom.setAttribute('src', thumbUrl);
                previewDom.style.display = 'initial';
                deleteBtn.style.display = 'initial';
                triggerChange(valueFld);
            }
        }

        function deleteImage() {
            let fld = this.closest('.commerce-image-field'),
                previewDom = fld.querySelector('.commerce-image-field-preview img'),
                valueFld = fld.querySelector('.commerce-image-field-value');

            this.style.display = 'none';
            previewDom.style.display = 'none';
            valueFld.value = '';
            triggerChange(valueFld);
        }
    }

    /****************
     * EVENT HANDLERS
     ****************/

    // Event handler for field change
    sendKeyOnChange(dom, field) {
        let form = dom.querySelector('form'),
            url = form.action + '&_commerce_form_reload=1&' + field.name + '=' + field.value;

        for (const [key, value] of new FormData(form).entries()) {
            if (!['_commerce_ajax', '_handleSubmit', field.name].includes(key)) {
                url += `&${key}=${value}`;
            }
        }

        dom.classList.add('modal-loading');
        Commerce.Request.get(url, {
            onSuccess: function (response) {
                Commerce.Modal.reloadModalForm(dom, response);
            }
        });
    }
}


class CommerceProductsTV {
    constructor() {
        this.tvs = document.querySelectorAll('.commerce-productstv');

        for (let i = 0; i < this.tvs.length; i++) {
            this.initTV(this.tvs[i]);
        }
    }

    initTV(dom) {
        const input = dom.querySelector('.commerce-productstv-value'),
            productList = dom.querySelector('.commerce-productstv-products'),
            maxProducts = parseInt(productList.getAttribute('data-max-products'));

        /**
         * Add the listener to the New Product button. On successful create, this will add the product to
         * the products grid automatically.
         * @type {Element}
         */
        let addProductBtn = dom.querySelector('.commerce-productstv-add-product');
        addProductBtn.addEventListener('click', function (e) {
            e.preventDefault();
            let opts = {};
            opts.successCallback = function (data) {
                if (data.record && data.record.id > 0) {
                    addProduct(data.record);
                    return true;
                }
                return false;
            };
            Commerce.Modal.openLoadingModal({
                title: addProductBtn.innerText.trim()
            });
            Commerce.Request.get(addProductBtn.getAttribute('href'), {
                onSuccess: function (response) {
                    Commerce.Modal.openModal(response, opts);
                }
            });
        });

        /**
         * Add the listener to the Link Existing Product button. This loads the product/link endpoint with the callback set
         * @type {Element}
         */
        let linkProductBtn = dom.querySelector('.commerce-productstv-find-product');
        linkProductBtn.addEventListener('click', function (e) {
            e.preventDefault();
            let opts = {};
            opts.successCallback = function (data) {
                if (data.id && data.id > 0) {
                    addProduct({
                        id: data.id,
                        name: 'Loading...'
                    });
                    return true;
                }
                return false;
            };

            Commerce.Modal.openLoadingModal();
            Commerce.Request.get(linkProductBtn.getAttribute('data-href'), {
                onSuccess: function (response) {
                    Commerce.Modal.openModal(response, opts);
                }
            });
        });

        dom.addEventListener('click', function (e) {
            /**
             * Add the listener to the Edit Product button to automatically refresh the product info on save
             */
            if (e.target.matches('.commerce-productstv-edit-product')) {
                if (event.ctrlKey || event.metaKey) {
                    return true;
                }
                e.preventDefault();
                let opts = {};
                opts.successCallback = function (data) {
                    if (data.record && data.record.id > 0) {
                        updateProductInfo(data.record.id);
                    }
                    return false;
                };

                Commerce.Modal.loadLinkModal.bind(Commerce.Modal)(e.target.getAttribute('href'), '', opts);
            }
            /**
             * Add the listener to the Unlink button which disconnects the product from the TV, while leaving it in place.
             */
            else if (e.target.matches('.commerce-productstv-unlink-product')) {
                e.preventDefault();
                let productRow = e.target.closest('.commerce-productstv-product'),
                    productId = productRow.getAttribute('data-product-id');
                unlinkProduct(productId);
            }
            /**
             * Add the listener to the Delete product to open the delete modal and remove it from the TV on success
             */
            else if (e.target.matches('.commerce-productstv-delete-product')) {
                e.preventDefault();
                let opts = {};
                opts.successCallback = function (data) {
                    if (data.record && data.record.id > 0) {
                        unlinkProduct(data.record.id);
                        return true;
                    }
                    return false;
                };

                Commerce.Modal.loadLinkModal.bind(Commerce.Modal)(e.target.getAttribute('href'), '', opts);
            }
        });

        /**
         * Instantiate Dragula for the drag & drop ordering
         */
        let drake = dragula([productList], {
            moves: function (el, container, handle) {
                return handle.classList.contains('commerce-productstv-product-sort-handle') || handle.parentNode.classList.contains('commerce-productstv-product-sort-handle');
            }
        });
        drake.on('drop', function() {
            // We use a timeout here to let dragula place it in the DOM first
            setTimeout(function() {
                let products = productList.querySelectorAll('.commerce-productstv-product'),
                    value = [];
                for (let i = 0; i < products.length; i++) {
                    value.push(products[i].getAttribute('data-product-id'));
                }
                value = value.join(',');
                input.value = value;
            }, 100);
        });


        /**
         * Make sure that on init the add/link buttons are hidden if we have too many products already
         */
        showOrHideAddButtons();
        function showOrHideAddButtons() {
            if (maxProducts > 0 && productList.children.length >= maxProducts) {
                addProductBtn.style.display = 'none';
                linkProductBtn.style.display = 'none';
            }
            else {
                addProductBtn.style.display = 'inline-block';
                linkProductBtn.style.display = 'inline-block';
            }
        }

        /**
         * Handle adding a product to both the UI and the hidden input. Provide an object with the id and name, the
         * rest will be retrieved via AJAX.
         * @param product
         */
        function addProduct(product) {
            let val = input.value,
                vals = val.length > 0 ? val.split(',') : [];

            if (vals.indexOf(product.id) === -1) {
                vals.push(product.id);
            }
            input.value = vals.join(',');

            let newProduct = document.createElement('li');
            newProduct.classList.add('commerce-productstv-product');
            newProduct.setAttribute('data-product-id', product.id);
            newProduct.innerHTML = '<header class="commerce-productstv-product-header"><i class="icon icon-refresh icon-spin"></i> ' + product.name + '</header>';
            productList.appendChild(newProduct);
            updateProductInfo(product.id);
            showOrHideAddButtons();
        }

        /**
         * Handle unlinking a product from the resource.
         * @param product
         */
        function unlinkProduct(product) {
            let val = input.value,
                vals = val.split(',');

            let index = vals.indexOf(product + "");
            if (index !== -1) {
                vals.splice(index, 1);
                let productListItem = dom.querySelectorAll('.commerce-productstv-product[data-product-id="' + product + '"]');
                for (let i = 0; i < productListItem.length; i++) {
                    // Previously we actually removed the list item, like so
                    //    productListItem[i].parentNode.removeChild(productListItem[i]);
                    // However, due to what might be an obscure Firefox 65 bug, that causes the resource save to fail with
                    // an not-very-useful error: uncaught exception: [object Object]
                    //
                    // Hiding the item visually has the drawback of not being able of expanding a re-linked item that
                    // was unlinked, but that's better than not being able of saving the resource at all.
                    //
                    productListItem[i].style.display = 'none';
                }
            }
            else {
                console.error('cannot find product to unlink', product, val, vals);
            }
            input.value = vals.join(',');
            showOrHideAddButtons();
        }

        /**
         * Update the product information for a specific product over AJAX.
         * @param id
         */
        function updateProductInfo(id) {
            Commerce.Request.get(Commerce.Config.connector_url + '?action=mgr/tvs/products/getproduct&product=' + id + '&wctx=' + Commerce.Config.wctx, {
                onSuccess: function (response) {
                    let responseDom = document.createElement('div');
                    responseDom.innerHTML = response;
                    let productListItem = dom.querySelectorAll('.commerce-productstv-product[data-product-id="' + id + '"]');
                    for (let i = 0; i < productListItem.length; i++) {
                        let checkbox = productListItem[i].querySelector('.commerce-productstv-toggle-checkbox'),
                            opened = checkbox ? checkbox.checked : false;
                        productListItem[i].innerHTML = responseDom.querySelector('.commerce-productstv-product').innerHTML;
                        if (opened) {
                            productListItem[i].querySelector('.commerce-productstv-toggle-checkbox').checked = true;
                        }
                    }
                }
            });
        }
    }
}

class CommerceProductMatrixTV {
    constructor() {
        this.tvs = document.querySelectorAll('.commerce-productmatrix-container');

        for (let i = 0; i < this.tvs.length; i++) {
            this.initTV(this.tvs[i]);
        }
    }

    initTV(dom) {
        let valueField = dom.querySelector('.commerce-productmatrix-value'),
            matrixId = valueField.value,
            productTable = dom.querySelector('.commerce-productmatrix'),
            productTableBody = productTable.querySelector('tbody'),
            tableWrapper = dom.querySelector('.commerce-productmatrix-wrapper'),
            invalidOverlay = dom.querySelector('.commerce-productmatrix-invalid__overlay');

        setInterval(refreshMatrixTable, 60000);

        dom.addEventListener('click', function (e) {
            let target = e.target.nodeName === 'A' ? e.target : e.target.parentNode;
            if (target.matches('.cpmi-modal-link-with-refresh')) {
                if (e.ctrlKey || e.metaKey) {
                    return true;
                }
                e.preventDefault();
                let opts = {};
                opts.successCallback = function () {
                    refreshMatrixTable();
                };
                Commerce.Modal.loadLinkModal.bind(Commerce.Modal)(target.getAttribute('href'), '', opts);
            }

            else if (target.matches('.commerce-productmatrix-invalid__new')
                || target.matches('.commerce-productmatrix-invalid__duplicate')
                || target.matches('.commerce-productmatrix-invalid__reassign')) {
                e.preventDefault();
                let opts = {};
                opts.successCallback = function (data) {
                    if (!data.record.id) {
                        return false;
                    }

                    let oldId = valueField.value;
                    valueField.value = matrixId = data.record.id;

                    refreshMatrixTable(removeInvalidOverlay);

                    let btns = dom.querySelectorAll('.commerce-productmatrix-toolbar a');
                    btns.forEach(function (btn) {
                        btn.href = btn.href.replace('&id=' + oldId, '&id=' + matrixId);
                    });

                    // Mark dirty so user is prompted to save the resource
                    Ext.getCmp('modx-panel-resource').markDirty();

                    return true;
                };
                Commerce.Modal.loadLinkModal.bind(Commerce.Modal)(target.getAttribute('href'), '', opts);
            }
        });

        /**
         * Update the product information for a specific product over AJAX.
         */
        function refreshMatrixTable(callback) {
            Commerce.Request.get(Commerce.config.connector_url + '?action=mgr/tvs/matrix/render&matrix=' + matrixId, {
                onSuccess: function (response) {
                    let responseDom = document.createElement('div');
                    responseDom.innerHTML = response;

                    productTable.innerHTML = responseDom.firstChild.innerHTML;
                    productTableBody = productTable.querySelector('tbody');

                    if (callback) {
                        callback(response);
                    }
                }
            });
        }

        function removeInvalidOverlay() {
            tableWrapper.classList.remove('commerce-productmatrix-invalid__matrix');
            if (invalidOverlay && invalidOverlay.parentNode) {
                invalidOverlay.parentNode.removeChild(invalidOverlay);
                invalidOverlay = null;
            }
        }
    }
}


class CommerceProductPricingTV {
    constructor() {
        let tvs = document.querySelectorAll('.commerce-pricingtv');

        for (let i = 0; i < tvs.length; i++) {
            let valueField = tvs[i].querySelector('.commerce-pricingtv-value'),
                savedValue = valueField.value;

            try {
                savedValue = JSON.parse(savedValue);
            }
            catch (e) {
                savedValue = {};
            }

            // Make sure we have an object - don't accept numbers or other types that JSON.parse might spit out
            if (typeof savedValue !== 'object' || typeof savedValue === 'null') {
                savedValue = {};
            }

            Commerce.Fields.enhancePricingFields(tvs[i], function(value, currency) {
                savedValue[currency.alpha_code] = JSON.parse(value);
                valueField.value = JSON.stringify(savedValue);
            });
        }
    }
}

class CommerceNavigation {
    constructor() {
        document.addEventListener('click', (e) => {
            if (e.ctrlKey || e.metaKey) {
                return true;
            }

            let target = e.target.nodeName === 'A' ? e.target : e.target.parentNode;

            // If we have a target, let the browser do its normal thing
            if (!target || target.getAttribute('target') === '_blank') {
                return true;
            }

            // Allow jsnav to be explicitly ignored on any link
            if (target.matches('.commerce-ignore-jsnav')) {
                return true;
            }

            // Match clicks on the top nav
            if (target.matches('#commerce-top-nav a') || (target.parentNode && target.parentNode.matches('#commerce-top-nav a'))) {
                e.preventDefault();
                let prevActive = document.getElementById('commerce-top-nav').querySelector('.active');
                if (prevActive) {
                    prevActive.classList.remove('active');
                }
                target.classList.add('active');

                this.navigateFullPage(target.getAttribute('href'));
                return false;
            }

            // Side nav
            else if (target.matches('#commerce-side-nav a') || (target.parentNode && target.parentNode.matches('#commerce-side-nav a'))) {
                e.preventDefault();
                let prevActive = document.getElementById('commerce-side-nav').querySelector('.active');
                if (prevActive) {
                    prevActive.classList.remove('active');
                }
                target.classList.add('active');

                let url = target.getAttribute('href');

                this.navigateFullPage(url);
                return false;
            }

            // Links elsewhere with the commerce-ajax-fullpage class
            else if (target.matches('.commerce-ajax-fullpage')) {
                e.preventDefault();
                this.navigateFullPage(target.getAttribute('href'));
                return false;
            }
        });

        // Restore the page that the popstate says we're on
        let that = this;
        window.onpopstate = function() {
            if (window.location.href.indexOf('namespace=commerce') !== -1) {
                that.navigateFullPage.bind(that)(window.location.href, false);
            }
            else {
                window.location = window.location.href;
            }
        };
    }

    refresh () {
        this.navigateFullPage(window.location.href);
    }

    navigateFullPage (url, updateHistory) {
        if (url.indexOf('namespace=commerce') === -1) {
            window.location = url;
            return;
        }
        // If needed, update the history
        updateHistory = updateHistory !== false;
        if (updateHistory && window.history) {
            window.history.pushState(null, document.title, url);
        }
        let loader = Commerce.container.querySelector('.commerce-page-loader');
        loader.classList.add('active');

        Commerce.Request.get(url + '&_commerce_ajax_full=1', {
            onSuccess: function(response) {
                let responseDom = document.createRange();
                responseDom = responseDom.createContextualFragment(response);

                // Grab the title for the page and update it
                let titleDom = responseDom.querySelector('#commerce-header'),
                    title = titleDom ? titleDom.innerText || titleDom.textContent : 'Commerce';
                title.replace("/\n\t/", "").replace('&raquo;', '»');

                if (title.length && updateHistory && window.history) {
                    window.history.replaceState(null, title, url);
                }
                if (window.MODx && window.MODx.config && window.MODx.config.site_name) {
                    title += ' | ' + MODx.config.site_name;
                }
                document.title = title;

                // Update the container contents
                let container = responseDom.querySelector('.commerce-container');
                if (container) {
                    Commerce.container.innerHTML = '';
                    while (responseDom.firstChild) {
                        Commerce.container.appendChild(responseDom.firstChild);
                    }

                }
                else {
                    Commerce.container.innerHTML = response;
                }

                // Initiate dynamic components
                CommerceNavigation.initComponents(Commerce.container);
            }
        });
    }

    static initComponents (dom) {
        if (!dom) {
            return;
        }

        // Initiate grids inside the dom
        let grids = dom.querySelectorAll('.commerce-grid');
        if (grids.length > 0) {
            Commerce.Grid.initGrids(grids, Commerce.Grid);
        }

        // Enhance special field types
        Commerce.Fields.enhanceAll(dom);

        // Enhance stuff from modules
        for (let key in Commerce.Modules) {
            if (!Commerce.Modules.hasOwnProperty(key)) {
                continue;
            }
            let mod = Commerce.Modules[key];
            mod.onRender(dom);
        }

        // Resize the commerce container (which also includes the modal container) to ensure scrollability
        Commerce.resizeContainer();
    }
}

class CommerceRequest {
    constructor() {

    }

    get(url, opts) {
        opts = opts || {};
        opts.onSuccess = opts.onSuccess || function (response) {
                console.error('Request sent with no onSuccess handler', response);
            };

        new Promise(function (resolve, reject) {
            function reqListener() {
                resolve(this.responseText);
            }

            function reqError(err) {
                reject(err);
            }

            let oReq = new XMLHttpRequest();
            oReq.onload = reqListener;
            oReq.onerror = reqError;

            oReq.open('get', url + '&_commerce_ajax=1&HTTP_MODAUTH=' + MODx.siteId, true);
            oReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

            oReq.send();
        }).then(function (response) {
            opts.onSuccess(response);
        });

    }
}
