// Dark/Light Mode Toggle
function toggleDarkMode(){
    document.body.classList.toggle('dark-mode');
    // Save preference in localStorage
    if(document.body.classList.contains('dark-mode')){
        localStorage.setItem('theme','dark');
    } else {
        localStorage.setItem('theme','light');
    }
}

// Load theme on page load
window.onload = function(){
    if(localStorage.getItem('theme')==='dark'){
        document.body.classList.add('dark-mode');
    }
}

// Table Search Filter
function searchTable(inputId, tableId){
    const input = document.getElementById(inputId);
    const filter = input.value.toLowerCase();
    const table = document.getElementById(tableId);
    const tr = table.getElementsByTagName('tr');

    for(let i=1; i<tr.length; i++){
        let tdArray = tr[i].getElementsByTagName('td');
        let found = false;
        for(let j=0; j<tdArray.length; j++){
            if(tdArray[j].textContent.toLowerCase().indexOf(filter) > -1){
                found = true;
                break;
            }
        }
        tr[i].style.display = found ? '' : 'none';
    }
}

// Example: Attach search input dynamically
// <input type="text" id="userSearch" onkeyup="searchTable('userSearch','userTable')" placeholder="Search Users">
