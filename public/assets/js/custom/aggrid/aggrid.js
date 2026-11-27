"use strict";

window.AgGridHelper = (() => {

    function create({
        element,
        columnDefs = [],
        datasource = null,
        rowModelType = "clientSide",
        pagination = true,
        paginationPageSize = 20,
        rowHeight = 45,
        getRowHeight = null,
        defaultColDef = {},
        onGridReady = null,
        extra = {}
    }) {
        const gridElement = document.querySelector(element);

        if (!gridElement) {
            console.error(`AG Grid element not found: ${element}`);
            return null;
        }

        let gridApi = null;

        const gridOptions = {
            columnDefs,

            rowModelType,

            pagination,

            paginationPageSize,

            paginationPageSizeSelector: [20, 50, 100],

            rowHeight,

            ...(typeof getRowHeight === "function"
                ? { getRowHeight }
                : {}),

            defaultColDef: {
                sortable: true,
                filter: true,
                floatingFilter: true,
                resizable: true,
                minWidth: 120,
                flex: 1,
                ...defaultColDef
            },

            animateRows: true,

            suppressCellFocus: true,

            overlayLoadingTemplate: `
                <span class="ag-overlay-loading-center">
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Loading data...
                </span>
            `,

            overlayNoRowsTemplate: `
                <span class="text-muted">
                    No data found.
                </span>
            `,

            onGridReady(params) {
                gridApi = params.api;

                if (
                    rowModelType === "serverSide" &&
                    datasource
                ) {
                    params.api.setGridOption(
                        "serverSideDatasource",
                        datasource
                    );
                }

                if (typeof onGridReady === "function") {
                    onGridReady(params);
                }
            },

            ...extra
        };

        gridApi = agGrid.createGrid(gridElement, gridOptions);

        return gridApi;
    }

    return {
        create
    };
})();
