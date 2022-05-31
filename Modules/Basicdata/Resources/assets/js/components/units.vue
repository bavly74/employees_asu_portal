<template>
    <div>
        <div>
            <div
                class="page animate__animated animate__fadeInRight"
                data-page="1"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label>Name (English)</label>
                        <input
                            type="text"
                            name="name_en"
                            class="form-control"
                            v-model="name_en"
                        />
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label>Name (Arabic)</label>
                        <input
                            type="text"
                            name="name_ar"
                            class="form-control"
                            v-model="name_ar"
                        />
                    </div>
                </div>
                <div class="row" style="justify-content: flex-start !important">
                    <div class="form-group" style="width: 50% !important">
                        <label>Small Name for URL</label>
                        <input
                            type="text"
                            name="small_name"
                            class="form-control"
                            v-model="small_name"
                        />
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="2"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label for="">About English</label>
                        <textarea
                            name="about_en"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="about_en"
                        ></textarea>
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label for="">About Arabic</label>
                        <textarea
                            name="about_ar"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="about_ar"
                        ></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label for="">About Image</label>
                        <input type="file" class="dropify about_img" />
                    </div>
                    <div class="form-group" v-if="about_img">
                        <img
                            :src="about_img"
                            style="
                                width: 200px;
                                height: 200px;
                                object-fit: cover;
                            "
                            alt=""
                        />
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="3"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label for="">Structure English</label>
                        <textarea
                            name="structure_en"
                            class="form-control ckeditor"
                            cols="30"
                            rows="10"
                            v-model="structure_en"
                        ></textarea>
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label for="">Structure Arabic</label>
                        <textarea
                            name="structure_ar"
                            class="form-control ckeditor"
                            cols="30"
                            rows="10"
                            v-model="structure_ar"
                        ></textarea>
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="4"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label for="">Vision English</label>
                        <textarea
                            name="vision_en"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="vision_en"
                        ></textarea>
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label for="">Vision Arabic</label>
                        <textarea
                            name="vision_ar"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="vision_ar"
                        ></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label for="">Vision Image</label>
                        <input type="file" class="dropify vision_img" />
                    </div>
                    <div class="form-group" v-if="vision_img">
                        <img
                            :src="vision_img"
                            style="
                                width: 200px;
                                height: 200px;
                                object-fit: cover;
                            "
                            alt=""
                        />
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="5"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label for="">Mission English</label>
                        <textarea
                            name="mission_en"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="mission_en"
                        ></textarea>
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label for="">Mission Arabic</label>
                        <textarea
                            name="mission_ar"
                            class="form-control"
                            cols="30"
                            rows="10"
                            v-model="mission_ar"
                        ></textarea>
                    </div>
                </div>
            </div>
            <div
                class="page none animate__animated animate__fadeInRight"
                data-page="6"
            >
                <div class="row">
                    <div class="form-group" v-if="locale.includes('en')">
                        <label for="">Objectives English</label>
                        <textarea
                            name="objectives_en"
                            class="form-control ckeditor"
                            cols="30"
                            rows="10"
                            v-model="objectives_en"
                        ></textarea>
                    </div>
                    <div class="form-group" v-if="locale.includes('ar')">
                        <label for="">Objectives Arabic</label>
                        <textarea
                            name="objectives_ar"
                            class="form-control ckeditor"
                            cols="30"
                            rows="10"
                            v-model="objectives_ar"
                        ></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group">
                        <label for="">Objectives Image</label>
                        <input type="file" class="dropify obj_img" />
                    </div>
                    <div class="form-group" style="self-center" v-if="obj_img">
                        <img
                            :src="obj_img"
                            alt=""
                            style="
                                width: 200px;
                                height: 200px;
                                object-fit: cover;
                            "
                        />
                    </div>
                </div>
            </div>
            <button
                class="btn btn-primary p-2 mt-5 mr-2 bg-blue-400 next"
                type="button"
                @click="next"
                ref="next"
                v-if="page != 6"
            >
                Next
            </button>
            <button
                class="btn btn-primary p-2 mt-5 bg-green-400"
                type="button"
                @click="prev"
                v-if="hasPrevious"
            >
                Previous
            </button>
            <button
                class="btn btn-success p-2 mt-5 ml-2"
                type="button"
                @click="submit"
                v-show="page == 6"
            >
                Save
            </button>
        </div>
    </div>
</template>

<script>
import Axios from "axios";
import swal from "sweetalert";
const $ = require("jquery");
export default {
    name: "units",
    props: {
        unit: {
            required: false,
        },
        locale: {
            type: Array,
            required: true,
        },
    },
    data() {
        return {
            page: 1,
            hasPrevious: false,
            hasNext: false,
            hasSubmit: false,
            name_en: "",
            name_ar: "",
            small_name: "",
            about_en: "",
            about_ar: "",
            vision_en: "",
            vision_ar: "",
            mission_en: "",
            mission_ar: "",
            structure_en: "",
            structure_ar: "",
            objectives_ar: "",
            objectives_en: "",
            about_img: "",
            vision_img: "",
            obj_img: "",
        };
    },
    methods: {
        getStepElements(page) {
            const elements = Array.from(
                document.querySelectorAll(
                    `.page[data-page="${page}"] input:not([type="file"]) , .page[data-page="${page}"] textarea:not(.ckeditor)`
                )
            );
            let hasErrors = false;
            elements.forEach((element) => {
                if (!element.value) {
                    hasErrors = true;
                }
            });

            const els = $(`.page[data-page="${page}"] .ckeditor ~ div iframe`)
                .contents()
                .find("body");

            Array.from(els).forEach((el) => {
                if ($(el).html() == "<p><br></p>") {
                    hasErrors = true;
                }
            });

            return { hasErrors };
        },
        next() {
            // validate this step
            const { hasErrors } = this.getStepElements(this.page);
            if (!hasErrors) {
                this.hasPrevious = true;
                // get current element
                const [currentActiveElement] = this.getElement(this.page);
                currentActiveElement.classList.add("none");
                this.page++;
                if (this.page == 3) {
                    this.hasSubmit = true;
                }
                // get next step
                const [nextElement] = this.getElement(this.page);
                nextElement.classList.remove("none");
                // getTotalElements
                const stepsCount = document.querySelectorAll(".page").length;
                if (stepsCount == this.page) {
                }
                this.hasNext = true;
            } else {
                swal({
                    title: "Please Fill All The Fields",
                    icon: "error",
                    closeOnClickOutside: false,
                });
            }
        },
        getElement(page) {
            const steps = document.querySelectorAll(".page");
            return Array.from(steps).filter(
                (value) => value.dataset.page == page
            );
        },
        prev() {
            // show next button
            this.hasNext = false;
            this.hasSubmit = false;
            // get current element
            const [currentActiveElement] = this.getElement(this.page);
            currentActiveElement.classList.add("none");
            this.page--;
            const [nextElement] = this.getElement(this.page);
            nextElement.classList.remove("none");

            if (this.page == 1) {
                this.hasPrevious = false;
            }
        },
        submit() {
            const loader = document.createElement("div");
            loader.textContent = "Upload Percentage:";
            const loaderPercentage = document.createElement("div");
            loader.appendChild(loaderPercentage);
            const { hasErrors } = this.getStepElements(this.page);
            if (!hasErrors) {
                swal({
                    title: "Please Wait While We Are Proccessing Your Request ...",
                    button: false,
                    closeOnClickOutside: false,
                    content: loader,
                });
                const strcPage = document.querySelector(`.page[data-page="3"]`);
                const objPage = document.querySelector(`.page[data-page="6"]`);
                let form = new FormData();
                form.append("name_en", this.name_en);
                form.append("name_ar", this.name_ar);
                form.append("small_name", this.small_name);
                form.append("about_en", this.about_en);
                form.append("about_ar", this.about_ar);

                if (document.querySelector(".about_img").files.length > 0) {
                    form.append(
                        "about_img",
                        document.querySelector(".about_img").files[0]
                    );
                }

                form.append(
                    "structure_en",
                    strcPage
                        .querySelector("#cke_structure_en iframe")
                        .contentWindow.document.querySelector("body").innerHTML
                );
                if (this.locale.includes("ar")) {
                    form.append(
                        "structure_ar",
                        strcPage
                            .querySelector("#cke_structure_ar iframe")
                            .contentWindow.document.querySelector("body")
                            .innerHTML
                    );
                }

                form.append("vision_en", this.vision_en);
                form.append("vision_ar", this.vision_ar);

                if (document.querySelector(".vision_img").files.length > 0) {
                    form.append(
                        "vision_img",
                        document.querySelector(".vision_img").files[0]
                    );
                }

                form.append("mission_en", this.mission_en);
                form.append("mission_ar", this.mission_ar);

                form.append(
                    "objectives_en",
                    objPage
                        .querySelector("#cke_objectives_en iframe")
                        .contentWindow.document.querySelector("body").innerHTML
                );
                if (this.locale.includes("ar")) {
                    form.append(
                        "objectives_ar",
                        objPage
                            .querySelector("#cke_objectives_ar iframe")
                            .contentWindow.document.querySelector("body")
                            .innerHTML
                    );
                }

                if (document.querySelector(".obj_img").files.length > 0) {
                    form.append(
                        "obj_image",
                        document.querySelector(".obj_img").files[0]
                    );
                }

                if (this.unit) {
                    form.append("unit", this.unit.id);
                }

                Axios.post(route("units.store"), form, {
                    onUploadProgress: (progressEvent) => {
                        var percentCompleted = Math.round(
                            (progressEvent.loaded * 100) / progressEvent.total
                        );
                        loaderPercentage.textContent = percentCompleted + "%";
                    },
                })
                    .then((res) => {
                        if (res.data.msg == "success") {
                            swal({
                                title: "Data Was Successfully Updated",
                                icon: "success",
                            });
                            window.location.reload();
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        if (error.response.data.hasOwnProperty("errors")) {
                            const errors = error.response.data.errors;
                            const errorsKeys = Object.keys(errors);
                            const ulErrors = document.createElement("ul");
                            errorsKeys.forEach((key) => {
                                const li = document.createElement("li");
                                const liError = errors[key];
                                li.textContent = liError.join(", ");
                                ulErrors.appendChild(li);
                            });
                            swal({
                                title: "Plese Fix The Following Errors:",
                                icon: "error",
                                content: {
                                    element: ulErrors,
                                },
                            });
                        } else {
                            swal({
                                title: "Please Try Again Later",
                                icon: "error",
                                closeOnClickOutside: false,
                            });
                        }
                    });
            } else {
                swal({
                    title: "Please Fill All The Fields",
                    icon: "error",
                    closeOnClickOutside: false,
                });
            }
        },
    },
    mounted() {
        if (this.unit) {
            this.name_en = this.unit.name_en;
            this.name_ar = this.unit.name_ar;
            this.small_name = this.unit.small_name;

            this.about_en = this.unit.about_en;
            this.about_ar = this.unit.about_ar;
            this.about_img = "/esa/storage" + this.unit.about_img;

            this.obj_img = "/esa/storage" + this.unit.objectives_img;
            this.vision_img = "/esa/storage" + this.unit.vision_img;
            this.vision_en = this.unit.vision_en;
            this.vision_ar = this.unit.vision_ar;

            this.mission_en = this.unit.mission_en;
            this.mission_ar = this.unit.mission_ar;
        }
    },
    updated() {
        if (this.unit) {
            const strcPage = document.querySelector(`.page[data-page="3"]`);
            const objPage = document.querySelector(`.page[data-page="6"]`);
            this.$nextTick(() => {
                if (this.locale.includes("ar")) {
                    if (strcPage.querySelector("#cke_structure_ar iframe")) {
                        if (
                            strcPage
                                .querySelector("#cke_structure_ar iframe")
                                .contentWindow.document.querySelector("body")
                                .innerHTML !== "<p><br></p>"
                        ) {
                            strcPage
                                .querySelector("#cke_structure_ar iframe")
                                .contentWindow.document.querySelector(
                                    "body"
                                ).innerHTML = this.unit.structure_ar;
                        }
                    }
                }
                if (strcPage.querySelector("#cke_structure_en iframe")) {
                    if (
                        strcPage
                            .querySelector("#cke_structure_en iframe")
                            .contentWindow.document.querySelector("body")
                            .innerHTML !== "<p><br></p>"
                    ) {
                        strcPage
                            .querySelector("#cke_structure_en iframe")
                            .contentWindow.document.querySelector(
                                "body"
                            ).innerHTML = this.unit.structure_en;
                    }
                }

                if (objPage.querySelector("#cke_objectives_en iframe")) {
                    objPage
                        .querySelector("#cke_objectives_en iframe")
                        .contentWindow.document.querySelector(
                            "body"
                        ).innerHTML = this.unit.objectives_en;
                }
                if (this.locale.includes("ar")) {
                    if (objPage.querySelector("#cke_objectives_ar iframe")) {
                        objPage
                            .querySelector("#cke_objectives_ar iframe")
                            .contentWindow.document.querySelector(
                                "body"
                            ).innerHTML = this.unit.objectives_ar;
                    }
                }
            });
        }
    },
};
</script>
<style lang="scss" scoped>
.page {
    transition: 0.5s;
    opacity: 1;
}
.none {
    display: none;
    transition: 0.5s;
    opacity: 0;
}
.control {
    display: flex;
    justify-content: space-between;
}
.active {
    @apply bg-blue-400 text-white;
}
.d-none {
    display: none;
}
.content-page {
    display: none;
    &.active-item {
        display: block;
    }
}

.list-complete-item {
    transition: all 1s;
}

.list-complete-enter,
.list-complete-leave-active {
    opacity: 0;
    height: 0px;
    margin-top: 0px;
    padding: 0px;
    border: solid 0px;
}
</style>
