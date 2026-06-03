<template>
<div class="container mt-4">

    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold">
            Sistema de Gestión de Cursos
        </h1>

        <p class="text-muted">
            Laravel 12 + Vue + SQLite
        </p>
    </div>

    <!-- DOCENTES -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">
            Registrar Docente
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-5">
                    <input
                        v-model="docente.nombres"
                        class="form-control"
                        placeholder="Nombres del docente">
                </div>

                <div class="col-md-5">
                    <input
                        v-model="docente.correo"
                        class="form-control"
                        placeholder="Correo electrónico">
                </div>

                <div class="col-md-2">
                    <button
                        class="btn btn-primary w-100"
                        @click="guardarDocente">

                        {{ editandoDocente ? 'Actualizar' : 'Guardar' }}
                    </button>
                </div>

            </div>

        </div>

    </div>

    <div class="card shadow mb-4">

        <div class="card-header bg-secondary text-white">
        Docentes Registrados
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>

                    <tr
                        v-for="d in docentes"
                        :key="d.id">

                        <td>{{ d.id }}</td>
                        <td>{{ d.nombres }}</td>
                        <td>{{ d.correo }}</td>

                        <td>

                            <button
                                class="btn btn-warning btn-sm me-2"
                                @click="editarDocente(d)">
                                Editar
                            </button>

                            <button
                                class="btn btn-danger btn-sm"
                                @click="eliminarDocente(d.id)">
                                Eliminar
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    <!-- CURSOS -->

    <div class="card shadow mb-4">

        <div class="card-header bg-success text-white">
            Registrar Curso
        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-4">
                    <input
                        v-model="curso.nombre"
                        class="form-control"
                        placeholder="Nombre del curso">
                </div>

                <div class="col-md-2">
                    <input
                        v-model="curso.ciclo"
                        class="form-control"
                        placeholder="Ciclo">
                </div>

                <div class="col-md-2">
                    <input
                        v-model="curso.creditos"
                        type="number"
                        class="form-control"
                        placeholder="Créditos">
                </div>

                <div class="col-md-4">
                    <select
                        v-model="curso.docente_id"
                        class="form-select">

                        <option value="">
                            Seleccione docente
                        </option>

                        <option
                            v-for="d in docentes"
                            :key="d.id"
                            :value="d.id">

                            {{ d.nombres }}

                        </option>

                    </select>
                </div>

                <div class="col-md-8">
                    <input
                        type="file"
                        class="form-control"
                        @change="seleccionarImagen">
                </div>

                <div class="col-md-4">
                    <button
                        class="btn btn-success w-100"
                        @click="guardarCurso">

                        {{ editandoCurso ? 'Actualizar Curso' : 'Guardar Curso' }}
                    </button>
                </div>

            </div>

        </div>

    </div>

    <!-- TABLA -->

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            Lista de Cursos
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Curso</th>
                            <th>Docente</th>
                            <th>Ciclo</th>
                            <th>Créditos</th>
                            <th>Acción</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr
                            v-for="curso in cursos"
                            :key="curso.id">

                            <td>{{ curso.id }}</td>

                            <td>

                                <img
                                    v-if="curso.imagen"
                                    :src="'/storage/' + curso.imagen"
                                    class="img-thumbnail"
                                    width="120">

                                <span
                                    v-else
                                    class="text-muted">

                                    Sin imagen

                                </span>

                            </td>

                            <td>{{ curso.nombre }}</td>

                            <td>
                                {{ curso.docente?.nombres }}
                            </td>

                            <td>{{ curso.ciclo }}</td>

                            <td>{{ curso.creditos }}</td>

                            <td>

                                <button
                                    class="btn btn-warning btn-sm me-2"
                                    @click="editarCurso(curso)">
                                    Editar
                                </button>

                                <button
                                    class="btn btn-danger btn-sm"
                                    @click="eliminarCurso(curso.id)">
                                    Eliminar
                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
</template>

<script>
import axios from 'axios'

export default {

    data() {

        return {

            docentes: [],
            cursos: [],

            docente: {
                nombres: '',
                correo: ''
            },

            curso: {
                nombre: '',
                ciclo: '',
                creditos: '',
                docente_id: ''
            },

            imagen: null,

            editandoDocente: false,
            docenteEditandoId: null,

            editandoCurso: false,
            cursoEditandoId: null

        }

    },

    mounted() {

        this.cargarDocentes()
        this.cargarCursos()

    },

    methods: {

        cargarDocentes() {

            axios.get('/api/docentes')
                .then(res => {

                    this.docentes = res.data

                })

        },

        cargarCursos() {

            axios.get('/api/cursos')
                .then(res => {

                    this.cursos = res.data

                })

        },

        guardarDocente() {

            if(this.editandoDocente){

                axios.put(
                    '/api/docentes/' + this.docenteEditandoId,
                    this.docente
                )
                .then(()=>{

                    this.editandoDocente = false
                    this.docenteEditandoId = null

                    this.docente = {
                        nombres:'',
                        correo:''
                    }

                    this.cargarDocentes()

                    alert('Docente actualizado')

                })

            }else{

                axios.post('/api/docentes', this.docente)
                    .then(() => {

                        this.docente = {
                            nombres: '',
                            correo: ''
                        }

                        this.cargarDocentes()

                        alert('Docente registrado correctamente')

                    })

            }

        },

        editarDocente(docente){

            this.editandoDocente = true

            this.docenteEditandoId = docente.id

            this.docente = {

                nombres: docente.nombres,
                correo: docente.correo

            }

        },

        eliminarDocente(id) {

            if (!confirm('¿Desea eliminar este docente?')) {
                return
            }

            axios.delete('/api/docentes/' + id)
                .then(() => {

                this.cargarDocentes()
                this.cargarCursos()

                alert('Docente eliminado')

            })

        },

        seleccionarImagen(evento) {

            this.imagen = evento.target.files[0]

        },

        guardarCurso() {

            const formData = new FormData()

            formData.append('nombre', this.curso.nombre)
            formData.append('ciclo', this.curso.ciclo)
            formData.append('creditos', this.curso.creditos)
            formData.append('docente_id', this.curso.docente_id)

            if(this.imagen){
                formData.append('imagen', this.imagen)
            }

            if(this.editandoCurso){

                axios.post(
                    '/api/cursos/' + this.cursoEditandoId,
                    formData,
                    {
                        headers:{
                            'X-HTTP-Method-Override':'PUT'
                        }
                    }
                )
                .then(()=>{

                    this.editandoCurso = false
                    this.cursoEditandoId = null

                    this.curso = {
                        nombre:'',
                        ciclo:'',
                        creditos:'',
                        docente_id:''
                    }

                    this.cargarCursos()

                    alert('Curso actualizado')

                })

            }else{

                axios.post('/api/cursos', formData)
                    .then(() => {

                        this.curso = {
                            nombre: '',
                            ciclo: '',
                            creditos: '',
                            docente_id: ''
                        }

                        this.imagen = null

                        this.cargarCursos()

                        alert('Curso registrado correctamente')

                    })

            }

        },

        editarCurso(curso){

            this.editandoCurso = true

            this.cursoEditandoId = curso.id

            this.curso = {

                nombre: curso.nombre,
                ciclo: curso.ciclo,
                creditos: curso.creditos,
                docente_id: curso.docente_id

            }

        },

        eliminarCurso(id) {

            if (!confirm('¿Desea eliminar este curso?')) {
                return
            }

            axios.delete('/api/cursos/' + id)
                .then(() => {

                    this.cargarCursos()

                    alert('Curso eliminado')

                })

        }

    }

}
</script>