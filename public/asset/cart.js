$(document).ready(function () {
    count()
    $('.addtocart').click(function () {
        //alert("dkjldkkd");
        let id = $(this).data('id');
        let name = $(this).data('name');
        let price = $(this).data('price');
        //console.log(id,name,price);
        var item = {
            id: id,
            name: name,
            price: price,
            qty: 1,
        }
        console.log(item);
        // let itemdata = JSON.stringify(item);
        // localStorage.setItem('electronic', itemdata)

        let itemstring = localStorage.getItem('electronic');
        let itemarray;
        if (itemstring == null) {
            itemarray = [];

        } else {
            itemarray = JSON.parse(itemstring);
        }
        let status = false;
        $.each(itemarray, function (i, v) {
            if (id == v.id) {
                v.qty++;
                status = true;

            }
        })
        if (status == false) {
            itemarray.push(item);

        }
        let itemdata = JSON.stringify(itemarray);
        //console.log(itemdata);
        localStorage.setItem('electronic', itemdata);
        count()
    })
    $('.addToCartTwo').click(function () {
        alert("dkjldkkd");
        let id = $(this).data('id');
        let name = $(this).data('name');
        let price = $(this).data('price');
        let qty = $('#quantity').val();
        console.log(qty);

        //console.log(id,name,price);
        var item = {
            id: id,
            name: name,
            price: price,
            qty: qty,
        }
        console.log(item);
        // let itemdata = JSON.stringify(item);
        // localStorage.setItem('electronic', itemdata)

        let itemstring = localStorage.getItem('electronic');
        let itemarray;
        if (itemstring == null) {
            itemarray = [];

        } else {
            itemarray = JSON.parse(itemstring);
        }
        let status = false;
        $.each(itemarray, function (i, v) {
            if (id == v.id) {
                // v.qty ကို number ပြောင်းပြီး qty ကို number ပြောင်းပြီးပေါင်း
                v.qty = Number(v.qty) + Number(qty);
                status = true;
            }
        });
        if (status == false) {
            itemarray.push(item);

        }
        let itemdata = JSON.stringify(itemarray);
        //console.log(itemdata);
        localStorage.setItem('electronic', itemdata);
        count()
    })

    function count() {
        let itemstring = localStorage.getItem('electronic');
        if (itemstring) {
            let itemArray = JSON.parse(itemstring);
            //console.log(itemArray);

            let count = 0;
            $.each(itemArray, function (i, v) {
                if (itemArray != 0) {
                    count += v.qty;
                    $('#count').text(count);
                } else {
                    $('#count').text('0')
                }
            })
        }
    }
    getdata();

    function getdata() {
        $('#return_home').hide();
        let hasProduct = true;
        let itemstring = localStorage.getItem('electronic');
        if (itemstring) {
            let itemArray = JSON.parse(itemstring);
            if (itemArray.length == 0) {
                hasProduct = false;
            }


            let data = '';
            let no = 1;
            let total = 0;
            $.each(itemArray, function (i, v) {
                let name = v.name;
                let author = v.author;
                let image = v.image;
                let price = v.price;
                let qty = v.qty;

                data += `<tr>
                                <th scope="row" class="align-middle">${no++}</th>
                                <td>
                            <div class="d-flex align-items-center">
                              <img src="${image}" width="75" alt="..." />
                              <div class="ms-3">
                              <div class="fw-bold">${name}</div>
                              </div>
                            </div>
                          </td>
                                <td class="align-middle"><button class="min" data-key="${i}"> - </button>
                                ${qty}
                                <button class="max" data-key="${i}"> + </button></td>
                                <td class="align-middle">${price}</td>
                                <td class="align-middle">${price * qty}</td>
                                <td  class="align-middle">
                                    <button class="btn btn-outline-danger delete"><i class="fa-solid fa-trash"></i></button>
                                    
                                </td>
                                </tr>`;

                total += price * qty;

            })


            data += `
                    
                <tr>
                    <td colspan="4" align="right">Total : </td>
                    <td>${total}</td>
                        <td></td>


                    </tr>
                    `;

            $('tbody').html(data);

        } else {
            hasProduct = false;
        }
        if (!hasProduct) {
            $('tbody').html('<tr><td colspan="6" class="text-center">No Product Found</td></tr>');
            $('#return_home').show();

        }

    }
    $('tbody').on('click','.min',function(){
        let key = $(this).data('key');
        //alert("sksdjkjdf");
        let itemstring = localStorage.getItem('electronic');
        if(itemstring){
            let itemArray = JSON.parse(itemstring);
            $.each(itemArray, function(i,v){
                if(key == i){
                    v.qty--;
                    if(v.qty== 0){
                        let ans = confirm('Are you sure remove');
                        if (ans) {
                            itemArray.splice(key,1);

                            
                        }else{
                            v.qty = 1;
                        }
                    }
                }
            })
            let itemdata = JSON.stringify(itemArray);
            localStorage.setItem('electronic',itemdata);
            getdata();
            count();
        }
    })
    $('tbody').on('click','.max',function(){
        let key = $(this).data('key');
        //alert("sksdjkjdf");
        let itemstring = localStorage.getItem('electronic');
        if(itemstring){
            let itemArray = JSON.parse(itemstring);
            $.each(itemArray, function(i,v){
                if(key == i){
                    v.qty++;
                    
                }
            })
            let itemdata = JSON.stringify(itemArray);
            localStorage.setItem('electronic',itemdata);
            getdata();
            count();
        }
    })

})