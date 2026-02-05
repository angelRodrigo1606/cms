/**
 * Frontend Validation Module
 * Validación en tiempo real para formularios
 */

const Validator = {
    rules: {
        required: (value) => value.trim() !== '',
        email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
        minLength: (value, min) => value.length >= min,
        maxLength: (value, max) => value.length <= max,
    },

    messages: {
        required: 'Este campo es obligatorio',
        email: 'Introduce un correo electrónico válido',
        minLength: (min) => `Debe tener al menos ${min} caracteres`,
        maxLength: (max) => `No puede exceder ${max} caracteres`,
    },

    // Estilos para estados de validación
    styles: {
        valid: {
            border: 'border-[#10B981]',
            ring: 'ring-[#10B981]/20',
            icon: 'text-[#10B981]',
        },
        invalid: {
            border: 'border-red-400',
            ring: 'ring-red-400/20',
            icon: 'text-red-400',
        },
        default: {
            border: 'border-gray-200',
            ring: '',
            icon: 'text-[#374151]/40',
        }
    },

    /**
     * Inicializa validación en un formulario
     */
    init(formSelector, config = {}) {
        const form = document.querySelector(formSelector);
        if (!form) return;

        const fields = config.fields || {};

        // Validar campos en tiempo real
        Object.keys(fields).forEach(fieldName => {
            const input = form.querySelector(`[name="${fieldName}"]`);
            if (!input) return;

            // Crear contenedor de error si no existe
            this.createErrorContainer(input);

            // Eventos de validación
            input.addEventListener('blur', () => this.validateField(input, fields[fieldName]));
            input.addEventListener('input', () => {
                // Validar después de un pequeño delay para mejor UX
                clearTimeout(input._validationTimeout);
                input._validationTimeout = setTimeout(() => {
                    if (input._touched) {
                        this.validateField(input, fields[fieldName]);
                    }
                }, 300);
            });

            // Marcar como tocado en blur
            input.addEventListener('blur', () => input._touched = true);
        });

        // Validar todo el formulario antes de enviar
        form.addEventListener('submit', (e) => {
            let isValid = true;

            Object.keys(fields).forEach(fieldName => {
                const input = form.querySelector(`[name="${fieldName}"]`);
                if (input) {
                    input._touched = true;
                    if (!this.validateField(input, fields[fieldName])) {
                        isValid = false;
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
                // Hacer focus en el primer campo con error
                const firstError = form.querySelector('.validation-error:not(.hidden)');
                if (firstError) {
                    const input = firstError.previousElementSibling?.querySelector('input, textarea')
                        || firstError.closest('.field-group')?.querySelector('input, textarea');
                    input?.focus();
                }
            }
        });
    },

    /**
     * Crea contenedor para mensajes de error
     */
    createErrorContainer(input) {
        const wrapper = input.closest('.field-group') || input.parentElement.parentElement;
        if (wrapper.querySelector('.validation-error')) return;

        const errorDiv = document.createElement('div');
        errorDiv.className = 'validation-error hidden mt-2 text-sm text-red-500 flex items-center gap-1';
        errorDiv.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            <span class="error-message"></span>
        `;
        wrapper.appendChild(errorDiv);
    },

    /**
     * Valida un campo individual
     */
    validateField(input, rules) {
        const value = input.value;
        const wrapper = input.closest('.field-group') || input.parentElement.parentElement;
        const errorDiv = wrapper.querySelector('.validation-error');
        const errorMessage = errorDiv?.querySelector('.error-message');
        let isValid = true;
        let message = '';

        // Verificar cada regla
        for (const rule of rules) {
            if (typeof rule === 'string') {
                // Regla simple (ej: 'required', 'email')
                if (!this.rules[rule]?.(value)) {
                    isValid = false;
                    message = this.messages[rule];
                    break;
                }
            } else if (typeof rule === 'object') {
                // Regla con parámetros (ej: { minLength: 6 })
                const [ruleName, param] = Object.entries(rule)[0];
                if (!this.rules[ruleName]?.(value, param)) {
                    isValid = false;
                    message = typeof this.messages[ruleName] === 'function'
                        ? this.messages[ruleName](param)
                        : this.messages[ruleName];
                    break;
                }
            }
        }

        // Actualizar UI
        this.updateFieldState(input, isValid, message);

        if (errorDiv && errorMessage) {
            if (isValid) {
                errorDiv.classList.add('hidden');
            } else {
                errorDiv.classList.remove('hidden');
                errorMessage.textContent = message;
            }
        }

        return isValid;
    },

    /**
     * Actualiza el estado visual del campo
     */
    updateFieldState(input, isValid, message) {
        const { valid, invalid, default: defaultStyle } = this.styles;

        // Limpiar clases anteriores
        input.classList.remove(
            valid.border, invalid.border, defaultStyle.border,
            'ring-2', valid.ring, invalid.ring
        );

        if (!input._touched) {
            input.classList.add(defaultStyle.border);
            return;
        }

        if (isValid) {
            input.classList.add(valid.border, 'ring-2', valid.ring);
        } else {
            input.classList.add(invalid.border, 'ring-2', invalid.ring);
        }

        // Actualizar icono si existe
        const icon = input.parentElement.querySelector('svg');
        if (icon) {
            icon.classList.remove(valid.icon, invalid.icon, defaultStyle.icon);
            icon.classList.add(isValid ? valid.icon : (input._touched ? invalid.icon : defaultStyle.icon));
        }
    },

    /**
     * Muestra contador de caracteres
     */
    addCharCounter(inputSelector, maxLength) {
        const input = document.querySelector(inputSelector);
        if (!input) return;

        const counter = document.createElement('div');
        counter.className = 'char-counter text-xs text-[#374151]/50 mt-1 text-right';
        counter.textContent = `0 / ${maxLength}`;
        input.parentElement.appendChild(counter);

        input.addEventListener('input', () => {
            const length = input.value.length;
            counter.textContent = `${length} / ${maxLength}`;

            if (length > maxLength * 0.9) {
                counter.classList.add('text-[#F97316]');
                counter.classList.remove('text-red-500', 'text-[#374151]/50');
            } else if (length > maxLength) {
                counter.classList.add('text-red-500');
                counter.classList.remove('text-[#F97316]', 'text-[#374151]/50');
            } else {
                counter.classList.add('text-[#374151]/50');
                counter.classList.remove('text-[#F97316]', 'text-red-500');
            }
        });
    }
};

// Exportar para uso global
window.Validator = Validator;

export default Validator;
