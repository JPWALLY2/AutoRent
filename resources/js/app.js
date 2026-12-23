import $ from "jquery";
import "jquery-mask-plugin";
import "@fortawesome/fontawesome-free/css/all.min.css";

window.$ = $;
window.jQuery = $;

$(document).ready(function () {
    const sidebar = $("#sidebar");
    const overlay = $("#sidebarOverlay");

    const openButton = $("#openSidebar");
    const closeButton = $("#closeSidebar");

    if (!sidebar.length || !overlay.length) {
        return;
    }

    function openSidebar() {
        sidebar.removeClass("-translate-x-full");
        overlay.removeClass("hidden");
        $("body").addClass("overflow-hidden");
    }

    function closeSidebar() {
        sidebar.addClass("-translate-x-full");
        overlay.addClass("hidden");
        $("body").removeClass("overflow-hidden");
    }

    openButton.on("click", openSidebar);

    closeButton.on("click", closeSidebar);

    overlay.on("click", closeSidebar);

    $(document).on("keydown", function (event) {
        if (event.key === "Escape") {
            closeSidebar();
        }
    });
});
// Carrega o plugin depois de disponibilizar o jQuery
import("jquery-mask-plugin").then(() => {
    $(function () {
        $("#cpf").mask("000.000.000-00");
        $("#phone").mask("(00) 00000-0000");
        $('input[name="zip_code"]').mask("00000-000");

        // Consulta CEP
        let ultimoCepConsultado = "";

        $("#zip_code").on("blur", function () {
            const cep = $(this).val().replace(/\D/g, "");

            if (cep.length !== 8) {
                return;
            }

            if (cep === ultimoCepConsultado) {
                return;
            }

            ultimoCepConsultado = cep;

            $("#cep-loading").removeClass("hidden");
            $("#cep-message")
                .removeClass("text-red-500 text-green-600")
                .text("Buscando endereço...");

            $.ajax({
                url: `https://viacep.com.br/ws/${cep}/json/`,
                method: "GET",
                dataType: "json",
                timeout: 10000,

                success: function (data) {
                    if (data.erro) {
                        $("#cep-message")
                            .addClass("text-red-500")
                            .text("CEP não encontrado.");

                        ultimoCepConsultado = "";
                        return;
                    }

                    $("#address").val(data.logradouro);
                    $("#neighborhood").val(data.bairro);
                    $("#city").val(data.localidade);
                    $("#state").val(data.uf);

                    $("#cep-message")
                        .addClass("text-green-600")
                        .text("Endereço encontrado com sucesso!");
                },

                error: function () {
                    $("#cep-message")
                        .addClass("text-red-500")
                        .text(
                            "Não foi possível consultar o CEP. Tente novamente.",
                        );

                    ultimoCepConsultado = "";
                },

                complete: function () {
                    $("#cep-loading").addClass("hidden");
                },
            });
        });
    });
});

const togglePassword = $("#togglePassword");
const password = $("#password");
const eyeIcon = $("#eyeIcon");

togglePassword.on("click", function () {
    const isPassword = password.attr("type") === "password";

    password.attr("type", isPassword ? "text" : "password");

    eyeIcon.toggleClass("fa-eye");
    eyeIcon.toggleClass("fa-eye-slash");
});
