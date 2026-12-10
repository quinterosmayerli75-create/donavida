import { useMutation, useQueryClient } from '@tanstack/react-query'
import { mensajeDeError } from '../../compartido/utilidades'
import { desactivarHospital, validarHospital } from './api'

// Validar o desactivar un hospital; al terminar se recargan las listas del administrador
export function useAccionHospital() {
  const clienteConsultas = useQueryClient()
  return useMutation({
    mutationFn: ({ id, accion }: { id: number; accion: 'validar' | 'desactivar' }) =>
      accion === 'validar' ? validarHospital(id) : desactivarHospital(id),
    onSuccess: () => clienteConsultas.invalidateQueries({ queryKey: ['admin'] }),
    onError: (error) => alert(mensajeDeError(error)),
  })
}
