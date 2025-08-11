<?php include 'includes/header.php'; ?>
<main>
    <section>
        <h2>Información de Materiales</h2>
        <form method="post" action="procesar.php">
            <fieldset>
                <legend>Cantidad de Mezcla</legend>
                <div>
                    <p>
                    Nota: Recuerde que el valor a ingresar debe expresarse en gramos (g). Por ejemplo, 1 000 g = 1 kg. Este sera la mezcla totalizada necesaria para la fundición de n volumenes de moldes para materas.
                    </p>
                </div>
                <div>
                    <label for="cantMezcla">Cantidad de Mezcla</label>
                    <input type="number" name="cantMezcla" id="cantMezcla" min="1" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Valores de Materiales</legend>
                <div>
                    <p>
                        Nota: Los valores a ingresar en cada item deben especificarse con el precio actual, ya sea por kilogramo (kg) o por litro (L), según corresponda a la mezcla que está cotizando. Esto permitirá calcular el valor total de la mezcla a preparar, según la cantidad indicada.
                    </p>
                </div>
                <div>
                    <label for="valueCemento">Cemento (kg)</label>
                    <input type="number" name="valueCemento" id="valueCemento" value="2500" min="1" required>
                </div>

                <div>
                    <label for="valueYeso">Yeso (kg)</label>
                    <input type="number" name="valueYeso" id="valueYeso" value="3000" min="1" required>
                </div>

                <div>
                    <label for="valueMarmolina">Marmolina (kg)</label>
                    <input type="number" name="valueMarmolina" id="valueMarmolina" value="500" min="1" required>
                </div>

                <div>
                    <label for="valueBorax">Bórax (kg)</label>
                    <input type="number" name="valueBorax" id="valueBorax" min="1" value="16000" required>
                </div>

                <div>
                    <label for="valueAcronal">Acronal (lt)</label>
                    <input type="number" name="valueAcronal" id="valueAcronal" value="40000" min="1" required>
                </div>

                <div>
                    <label for="valueAgua">Agua (lt)</label>
                    <input type="number" name="valueAgua" id="valueAgua" value="180" min="1" required>
                </div>
            </fieldset>
            <div class="div-button">
                <button type="submit">Calcular</button>
            </div>
        </form>
    </section>

    <!-- <section>
        <h2>Tabla de Cantidades y Precios por Material</h2>
        <!-- Aquí se generará la tabla con PHP en procesar.php -->
    <!-- </section> -->
</main>
<?php include 'includes/footer.php'; ?>
