// use gym_nosql

// 1. Sustituye a las tablas 'photo' y 'user_photo'
db.fotos_usuarios.insertOne({
  id_user: 1,
  archivo_base64: "data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEASABIAAD...",
  formato: "jpg",
  fecha_subida: new Date()
})

// 2. Sustituye a la tabla 'reports'
db.reportes_conducta.insertOne({
  id_user: 1,
  reason: "Uso indebido de equipo en área de pesas",
  sentence: "Sanction",
  time: new Date(),
  timeSanctioned: "7 días",
  detalles_adicionales: {
    sucursal: "OTAY",
    reportado_por_staff_id: 2,
    evidencia_adjunta: true
  }
})

// 3. Sustituye a la tabla 'Equipment_repair_assigment'
db.bitacora_reparaciones.insertOne({
  id_equipment: 1,
  id_user: 2,
  description: "Cambio de polea principal y lubricación de cables",
  date_start: new Date("2026-11-25T09:00:00Z"),
  date_end: null,
  estatus_actual: "En proceso",
  refacciones_utilizadas: ["Polea acero 4 pulgadas", "Cable recubierto 3m"]
})