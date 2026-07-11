function copyCode(button)
{
    const code =
        document.getElementById(
            'success-code'
        ).innerText;

    navigator.clipboard.writeText(code);

    button.innerHTML =
        '<i class="fa-solid fa-check"></i>';

    button.classList.add(
        'text-success'
    );

    setTimeout(() => {

        button.innerHTML =
            '<i class="fa-regular fa-copy"></i>';

        button.classList.remove(
            'text-success'
        );

    }, 2000);
}
