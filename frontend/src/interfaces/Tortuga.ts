import type { Arma } from "./Arma";

export interface Tortuga{
    id: number;
    nombre: string;
    color_antifaz: string;
    edad: number;
    arma?: Arma;
}