<style>
    /* Style personnalisé pour les toasts */
    .toastify {
        padding: 12px 20px;
        color: #fff;
        display: inline-block;
        box-shadow: 0 3px 6px -1px rgba(0, 0, 0, 0.12), 0 10px 36px -4px rgba(76, 86, 103, 0.1);
        background: #fff;
        position: fixed;
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.215, 0.61, 0.355, 1);
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        max-width: calc(50% - 20px);
        z-index: 9999;
    }

    .toastify.on {
        opacity: 1;
    }

    .toast-close {
        opacity: 0.4;
        padding: 0 5px;
    }

    .toastify-right {
        right: 15px;
    }

    .toastify-left {
        left: 15px;
    }

    .toastify-top {
        top: 15px;
    }

    .toastify-bottom {
        bottom: 15px;
    }

    .toastify-rounded {
        border-radius: 25px;
    }

    .toastify-avatar {
        width: 1.5em;
        height: 1.5em;
        margin: -7px 5px;
        border-radius: 2px;
    }

    .toastify-center {
        margin-left: auto;
        margin-right: auto;
        left: 0;
        right: 0;
        max-width: fit-content;
        max-width: -moz-fit-content;
    }

    @media only screen and (max-width: 360px) {

        .toastify-left,
        .toastify-right {
            margin-left: auto;
            margin-right: auto;
            left: 0;
            right: 0;
            max-width: fit-content;
        }
    }

    /* Style pour le bouton toggle password */
    #togglePassword {
        transition: all 0.3s ease;
    }

    #togglePassword:hover {
        opacity: 0.7;
    }

    #togglePassword:focus {
        outline: none;
        box-shadow: none;
    }

    /* Centrage amélioré du contenu */
    .min-vh-100 {
        min-height: 100vh;
    }
</style>