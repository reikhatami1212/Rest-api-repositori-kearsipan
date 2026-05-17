$.getJSON('tes.json', function(data){

let menu = data.menu;
console.log(menu)


$.each(menu, function (i,isimenu){
let hargabaru
let classharga
    if(isimenu.hargabaru == 'Free')
        {hargabaru ='Free'
         classharga ='gratis'
        }
    else
        {
            hargabaru = 'Rp.'+ isimenu.hargabaru 
            classharga ="hargabaru"
        }
    $('#all-menu').append('<div class="card"><h2>'+isimenu.Kategori+'</h2><h3>'+isimenu.nama_menu+'</h3><img class="gambar" src="../kumpulan-gambar/'+isimenu.nama_menu+'.jpeg"alt="Maaf yah gambar ga ada"><p class="hargalama">Rp.'+isimenu.hargalama+'</p><p class="'+classharga+'">'+hargabaru+'</p></div>')


})
})
