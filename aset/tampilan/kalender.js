const popup = document.querySelector('.jurnal');

// open/close
const openpopup = () => popup.style.display = 'block';
const closepopup = () => popup.style.display = 'none';

//clicking table
document.querySelectorAll('.kotak').forEach(cell => {
  cell.addEventListener('click', () => {
    const { day, time, entryId, journal, title } = cell.dataset;
    
    // update
    document.getElementById('jurnalTitle').textContent = entryId ? 'Edit Jurnal' : 'Tambah Jurnal';
    document.getElementById('timeInfo').textContent = `${day} | ${time}`;
    
    // fill
    document.getElementById('eventId').value = entryId || '';
    document.getElementById('eventDay').value = day;
    document.getElementById('eventTime').value = time;
    document.getElementById('eventTitle').value = title || '';
    document.getElementById('eventDescription').value = journal || '';
    
    // delete button
    document.getElementById('deleteBtn').style.display = entryId ? 'inline-block' : 'none';
    
    openpopup();
  });
});

document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', closepopup);
});