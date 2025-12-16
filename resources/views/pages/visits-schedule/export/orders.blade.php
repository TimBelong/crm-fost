<style>
    .pdf_table{
        border-collapse: collapse;
    }

    .pdf_table tr:nth-of-type(odd){
        background: #eee;
    }

    .pdf_table th,
    .pdf_images_table th{
        border: 2px solid #262431 ;
        color: #262431;
        font-weight: bold;
    }

    .pdf_table td,
    .pdf_table th,
    .pdf_images_table th{
        padding: 0px 10px;
        border: 1px solid #ccc;
        text-align: left;
        font-size: 12px;
    }

    .pdf_images_table{
        width: 100%;
        border-collapse: collapse;
        margin: 20px auto;
    }

    .pdf_images_table td,
    .pdf_images_table th{
        padding: 10px;
    }

    .pdf_images_table tr th{
        text-align: center;
        font-size: 14px;
        font-weight: bold;
    }

    .attachment{
        margin-top: 50px;
    }

    .attachment img{
        margin: 0 5px;
    }

    img{
        display: block;
        margin: 0 auto;
        max-width: 300px;
    }

    .title{
        background-color: #262431;
        border-radius: 5px;
    }

    .title h1,
    .title h2,
    .title h4{
        color: #fff;
        line-height: 40px;
        padding: 5px 10px;
    }

    .title h3,
    .title h4{
        color: #fff;
        line-height: 20px;
        padding: 5px 10px;
    }
</style>

<div class="card-body">
    @foreach ($orders as $order)
        {{ view('visit-schedule.export.order', ['order' => $order]) }}
    @endforeach
</div>