const filterTanggal =
document.getElementById('filterTanggal');

if(filterTanggal){

    filterTanggal.addEventListener('change', function(){

        const tanggal =
        this.value;

        const rows =
        document.querySelectorAll(
        '#tableBooking tbody tr'
        );

        rows.forEach(function(row){

            const isiTanggal =
            row.querySelector('.tanggal')
            .innerText.trim();

            if(
                tanggal === "" ||
                isiTanggal === tanggal
            ){

                row.style.display = '';

            } else {

                row.style.display = 'none';

            }

        });

    });

}