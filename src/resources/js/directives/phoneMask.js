function formatPhone(value) {

    let inputNumbersValue =
        value.replace(/\D/g, '')

    let formattedInputValue = ''

    if (!inputNumbersValue) {
        return ''
    }

    if (
        ['7', '8', '9']
            .includes(inputNumbersValue[0])
    ) {

        if (inputNumbersValue[0] === '9') {

            inputNumbersValue =
                '7' + inputNumbersValue
        }

        formattedInputValue = '+7 '

        if (inputNumbersValue.length > 1) {

            formattedInputValue +=
                '(' +
                inputNumbersValue.substring(1, 4)
        }

        if (inputNumbersValue.length >= 5) {

            formattedInputValue +=
                ') ' +
                inputNumbersValue.substring(4, 7)
        }

        if (inputNumbersValue.length >= 8) {

            formattedInputValue +=
                '-' +
                inputNumbersValue.substring(7, 9)
        }

        if (inputNumbersValue.length >= 10) {

            formattedInputValue +=
                '-' +
                inputNumbersValue.substring(9, 11)
        }
    }

    return formattedInputValue
}

export default {

    mounted(el) {

        function applyMask() {

            const formatted =
                formatPhone(el.value)

            if (formatted !== el.value) {

                el.value = formatted

                el.dispatchEvent(
                    new Event('input', {
                        bubbles: true
                    })
                )
            }
        }

        el.addEventListener('input', applyMask)

        // стартовое значение
        setTimeout(applyMask)
    },

    updated(el) {

        const formatted =
            formatPhone(el.value)

        // 👇 БЕЗ dispatchEvent
        if (formatted !== el.value) {

            el.value = formatted
        }
    }
}