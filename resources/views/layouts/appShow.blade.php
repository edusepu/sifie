@yield('content')

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
 --}}
<script>
    $(document).ready(function() {
        /**
         * Agregando este metodo podemos implementar validaciones y mensajes customizados
         * declarando el patron en el atributo "pattern" y los mensajes en la KEY pattern-description
         * dentro del atributo data.
         * El mensaje por defecto seria "Este campo no Debe contener ningún carácter especial (ej:@,/,[],etc)"
         */
        $.validator.addMethod("patternValidator", function(value, element) {
            let pattern = new RegExp(/^[A-Za-záéíóúÁÉÍÓÚüÜñÑ]+[A-Za-záéíóúÁÉÍÓÚüÜñÑ\s]*$/g);
            if ($(element).data("pattern").trim().length !== 0) {
                try {
                    if ($(element).data("pattern") !== 'default') {
                        pattern = new RegExp($(element).data("pattern"));
                    }
                } catch (error) {
                    console.log(`No se ha reconocido el patron ${pattern}`)
                    pattern = new RegExp(/^[A-Za-záéíóúÁÉÍÓÚüÜñÑ]+[A-Za-záéíóúÁÉÍÓÚüÜñÑ\s]*$/g);
                }
            }

            var patternDescription = $(element).data("error-message");
            if (!pattern.test(value)) {
                $.validator.messages.patternValidator = patternDescription ||
                    "Este campo solo puede contener letras o valores no vacíos";
                return false;
            }
            return true;
        }, $.validator.messages.pattern);

        $("#form").validate({
            highlight: function(element, errorClass, validClass) {
                $(element).parents("div.input-group").addClass("is-invalid");

            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).parents(".error").removeClass("is-invalid");
                $(element).parents("div.input-group").removeClass("is-invalid");
            },
            submitHandler: function(form) {
                $('button[type="submit"]').html(
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Guardando...'
                );
                $('button[type="submit"]').attr("disabled", true);
                form.submit();
            },
            ignore: [], // Esto te permite decidir que inputs ignorar a la hora de hacer validaciones
        });

        // Aplica el validador a cada input con el atributo pattern
        $('input[data-pattern]').each(function() {
            var $input = $(this);
            $input.rules('add', {
                patternValidator: true
            });
        });
    });


    $(document).ready(function() {
        $.extend(jQuery.validator.messages, {
            required: "Este campo es requerido.",
            remote: "Por favor arregla este campo.",
            email: "Por favor, introduce una dirección de correo electrónico válida.",
            url: "Por favor, introduce una URL válida.",
            date: "Por favor introduzca una fecha valida.",
            dateISO: "Introduce una fecha válida (ISO)",
            number: "Por favor ingrese un número valido.",
            digits: "Por favor ingrese solo dígitos.",
            creditcard: "Por favor, introduzca un número de tarjeta de crédito válida.",
            equalTo: "Por favor, introduzca el mismo valor de nuevo.",
            accept: "Introduzca un valor con una extensión válida.",
            maxlength: $.validator.format("Introduzca no más de {0} caracteres."),
            minlength: $.validator.format("Introduzca al menos {0} caracteres."),
            rangelength: $.validator.format(
                "Introduzca un valor entre {0} y {1} caracteres de longitud."),
            range: $.validator.format("Introduzca un valor entre {0} y {1}."),
            max: $.validator.format("Introduzca un valor inferior o igual a {0}."),
            min: $.validator.format("Introduzca un valor superior o igual a {0}.")
        });
    });
</script>
