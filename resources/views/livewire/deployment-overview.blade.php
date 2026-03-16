<x-filament-widgets::widget>
    
    <style>
        .card {
        /* Add shadows to create the "card" effect */
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        transition: 0.3s;
        }

        /* On mouse-over, add a deeper shadow */
        .card:hover {
        box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
        }

        /* Add some padding inside the card container */
        .container {
            padding: 21px 21px;

            h4
            {
                text-transform:uppercase;
                font-weight:bold;
            }

            p
            {
                font-size:30px;
                font-weight:light;
            }
        }

        .card-container{
            display:flex;
            gap:10px;
        }
        
    </style>

    <div class="card-container">
        <div class="card">
            <div class="container">
                <h4><b>Deployed</b></h4>
                <p>{{ $deployed }}</p>
            </div>
        </div> 

        <div class="card">
            <div class="container">
                <h4><b>Stocked-in</b></h4>
                <p>{{ $stocked_in }}</p>
            </div>
        </div> 
    </div>

    

</x-filament-widgets::widget>
