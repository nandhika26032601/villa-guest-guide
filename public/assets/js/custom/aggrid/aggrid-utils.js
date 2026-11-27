"use strict";

window.GridUtils = {

    loading(api) {
        api.showLoadingOverlay();
    },

    empty(api) {
        api.showNoRowsOverlay();
    },

    hide(api) {
        api.hideOverlay();
    },

    refresh(api) {
        api.refreshCells();
    },

    refreshServer(api) {

        api.refreshServerSide({
            purge: true
        });

    },

    selected(api) {
        return api.getSelectedRows();
    },

    ids(api, key = "id") {

        return api
            .getSelectedRows()
            .map(item => item[key]);

    }

};
