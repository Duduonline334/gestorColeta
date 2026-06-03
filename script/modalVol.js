


function openModalCreate(idData, data, bairro) {
    const modalCreate = document.querySelector('#modalCreate');
    modalCreate.querySelector('input[name="idData"]').value = idData;
    modalCreate.querySelector('input[name="data"]').value = data;
    modalCreate.querySelector('input[name="bairro"]').value = bairro;
    modalCreate.style.display = "block";
}


function closeModalCreate() {
    const modalCreate = document.querySelector('#modalCreate');
    modalCreate.style.display = "none";
}
