"use strict";

window.Renderer = {

    badge(value, color) {

        return `
            <span class="badge badge-light-${color}">
                ${value}
            </span>
        `;

    },

    date(value) {

        if (!value) return "";

        return moment(value).format("DD MMM YYYY");

    },

    number(value) {

        return Number(value).toLocaleString();

    },

    action(buttons) {

        const div = document.createElement("div");

        div.className = "d-flex gap-2";

        buttons.forEach(btn => {

            div.innerHTML += `
                <button
                    class="btn btn-sm ${btn.class}"
                    title="${btn.title}">
                    <i class="${btn.icon}"></i>
                </button>
            `;

        });

        return div;

    }

};
