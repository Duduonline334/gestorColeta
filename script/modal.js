


function openModalCreate() {
    const modalCreate = document.querySelector('#modalCreate');
    modalCreate.style.display = "block";
}

function openModalEdit(id, nome, endereco, bairro) {
    const modalEdit = document.querySelector('#modalEdit');
    modalEdit.style.display = "block";
    modalEdit.querySelector('input[name="id"]').value = id;
    modalEdit.querySelector('input[name="nome"]').value = nome;
    modalEdit.querySelector('input[name="bairro"]').value = bairro;
    modalEdit.querySelector('input[name="endereco"]').value = endereco;
}

function closeModalCreate() {
    const modalCreate = document.querySelector('#modalCreate');
    modalCreate.style.display = "none";
}

function closeModalEdit() {
    const modalEdit = document.querySelector('#modalEdit');
    modalEdit.style.display = "none";
}