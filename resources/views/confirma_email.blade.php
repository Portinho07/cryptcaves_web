<body>
    <form action="{{ route('verifica.email', ['id' => $user->id]) }}" method="POST">
    @csrf

    <div>
        <label>Nome</label>
        <input type="text" name="name" value="{{ $user->name }}" readonly>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" readonly>
    </div>

    <div>
        <label>Código</label>
        <input type="text" name="codigo" required>
    </div>

    <button type="submit">Verificar</button>
</form>

</body>
<style>

body {
    margin: 0;
    padding: 0;
    height: 100vh;
    background-color: #000;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    display: flex;
    flex-direction: column; /* organiza os filhos em coluna */
    align-items: center;    /* centraliza horizontalmente */
}

.top-inputs {
    display: flex;
    gap: 20px;  /* espaço entre os dois inputs */
    margin-bottom: 20px; /* distância do terceiro input */
}

input {
    padding: 5px 15px;
    margin: 40px
    height: 50px;
    border-radius: 40px;
    background-color: transparent;
    border: 4px solid #28a745;
    color: white;
    outline: none;
    font-size: 16px;
}

button {
    margin-top: 20px;
    padding: 10px 30px;
    border-radius: 40px;
    border: 4px solid #28a745;
    background-color: transparent;
    color: white;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #28a745;
    color: #000;
}

</style>