</div>

<script>
function openEditModal(id, name, description, price) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_price').value = price;
    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function toggleAccountMenu() {
    document.getElementById("accountMenu").classList.toggle("show");
}

window.onclick = function(event) {
    if (!event.target.matches('.account-btn')) {
        let menu = document.getElementById("accountMenu");
        if (menu && menu.classList.contains("show")) {
            menu.classList.remove("show");
        }
    }
}
</script>

</body>
</html>