document.addEventListener('DOMContentLoaded', function () {
    const editBakeryItemForm = document.getElementById('editBakeryItemForm');


    const urlParams = new URLSearchParams(window.location.search);
    const itemId = urlParams.get('item');


    editBakeryItemForm.addEventListener('submit', function (event) {
        event.preventDefault();

      
        const itemName = document.getElementById('itemName').value;
        const itemType = document.getElementById('itemType').value;
        const itemPrice = document.getElementById('itemPrice').value;

      
        updateBakeryItem(itemId, itemName, itemType, itemPrice);
    });

 
    populateForm(itemId);
});

function populateForm(itemId) {
    
    fetch(`get_bakery_item.php?itemId=${itemId}`)
        .then(response => response.json())
        .then(data => {
          
            document.getElementById('itemId').value = data.id;
            document.getElementById('itemName').value = data.name;
            document.getElementById('itemType').value = data.type;
            document.getElementById('itemPrice').value = data.price;
        })
        .catch(error => console.error('Error:', error));
}


function updateBakeryItem(itemId, itemName, itemType, itemPrice) {
   
    fetch('update_bakery_item.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `itemId=${itemId}&itemName=${itemName}&itemType=${itemType}&itemPrice=${itemPrice}`,
    })
        .then(response => response.text())
        .then(data => {
          
            alert(data);
          
            window.location.href = 'view_bakery_items.html';
        })
        .catch(error => console.error('Error:', error));
}
