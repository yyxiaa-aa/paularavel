@extends('common.main')
@section('content')
    <div class="background-calculate">
        <div class="container" style="background-color: #f497c8;">
            <div class="row">
                <h1 style="font-weight: bold;">CALCULATOR DASHBOARD</h1>
                <h2 >Value 1: {{$param1}}</h2>
                <h2 >Value 2: {{$param2}}</h2>
                <h3 style="font-weight: bold;">Calculation Outcomes:</h3>
                <h3>Sum: {{ $sum }}</h3>
                <h3>Difference: {{ $difference }}</h3>
                <h3>Product: {{ $product }}</h3>
                <h3>Quotient: {{ $quotient }}</h3>
            </div>

            <div class="row">
                <div class="mb-3">
                    <label for="FormControlInput1" class="form-label" style="font-weight: bold;">Problem to Solve:</label>
                    <input type="text" class="form-control" id="FormControlInput1" placeholder="e.g., 20 + 15">
                </div>

                <div class="mb-3">
                    <label for="FormControlTextarea1" class="form-label" style="font-weight: bold;">How Did You Solve It?</label>
                    <textarea class="form-control" id="FormControlTextarea1" placeholder="Write down your solutions here..."></textarea>
                </div>

                <div id="inputFNameDiv">
                    <p style="font-weight: bold;">Submitted By: </p>
                    <input type="text" id="inputName" placeholder="Your Name">
                    <div class="g-button">
                        <input type="button" value="Calculate Result">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container border mt-3">
        <div class="row">
            <div class="col-lg-12 border col-md-6 col-sm-12"> Operand Guide: </div>
            <div class="col-lg-6 border col-md-6 col-sm-12"> Addition (+) </div>
            <div class="col-lg-6 border col-md-6 col-sm-12"> Subtraction (-) </div>
            <div class="col-lg-6 border col-md-6 col-sm-12"> Multiplication (x) </div>
            <div class="col-lg-6 border col-md-6 col-sm-12"> Division (÷) </div>
        </div>
    </div>

    <div class="container mt-3">
        <div class="row mb-3">
            <div class="col-lg-4 border col-md-6 col-sm-12"> First Input: </div>
            <div class="col-lg-4 border col-md-6 col-sm-12"> Operator: </div>
            <div class="col-lg-4 border col-md-6 col-sm-12"> Second Input: </div>
        </div>

        <div class="row">
            <div class="col-lg-6 border col-md-6 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: bold;">Addition Guide</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec varius tincidunt consectetur.</p>
                        <a href="#" class="btn btn-primary">Practice Addition</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 border col-md-6 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: bold;">Subtraction Guide</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec varius tincidunt consectetur.</p>
                        <a href="#" class="btn btn-primary">Practice Subtraction</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 border col-md-6 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: bold;">Multiplication Guide</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec varius tincidunt consectetur.</p>
                        <a href="#" class="btn btn-primary">Practice Multiplication</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 border col-md-6 col-sm-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title" style="font-weight: bold;">Division Guide</h5>
                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec varius tincidunt consectetur.</p>
                        <a href="#" class="btn btn-primary">Practice Division</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<style>
    .background-calculate {
        background-color: #de53ab !important;
        color: #420128;
        font-weight: 100;
    }

    .background-calculate .g-button {
        background-color: #f7d7ec;
    }

    #inputFNameDiv {
        font-size:  15px;
    }

    div {
        border-color: #000000;
        border-width: 1px;
        border-style: solid;
    }
</style>
@endsection