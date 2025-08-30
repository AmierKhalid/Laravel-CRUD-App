{{-- todo blade Counter Page --}}
<div>
    <div id="container">
        <h1>Counter Page</h1>
        <div class="counter">
            <button id="increment-btn" wire:click="increment">+</button>
            <div id="counter-value" >{{$counter}}</div>
            <button id="decrement-btn" wire:click="decrement">-</button>
        </div>
        <button id="reset" wire:click="reset_counter">Reset</button>
    </div>

 


{{-- !styling --}}
<style>
    * {
    box-sizing: border-box;
    margin: 0px;
    padding: 0px;
}

#container {
    height: 100vh;
    width: 100vw;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

#container h1 {
    margin: 30px;
}

.counter {
    width: 30%;
    display: flex;
    justify-content: center;
}

#increment-btn,
#decrement-btn,
#reset {
    height: 50px;
    width: 120px;
    padding: 0 40px;
    border-radius: 10px;
    font-size: 40px;
    background-color: #2e8d46;
    border: 2px solid #2e8d46;
    color: white;
    margin: 20px;
}

#reset {
    font-size: 20px;
}

#counter-value {
    height: 50px;
    min-width: 120px;
    border-radius: 10px;
    background-color: rgba(255, 0, 0, 0.187);
    margin-top: 20px;
    font-size: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
}

</style>
</div>
