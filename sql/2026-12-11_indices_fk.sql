-- Índices en columnas de relación (id_*) que no tenían ninguno.
-- Seguros: no cambian datos ni resultados, solo aceleran búsquedas por paciente/historia/turno.
ALTER TABLE histo        ADD INDEX idx_histo_paciente (id_paciente), ADD INDEX idx_histo_turno (id_turno), ADD INDEX idx_histo_profesional (id_profesional);
ALTER TABLE fotos        ADD INDEX idx_fotos_histo (id_histo), ADD INDEX idx_fotos_paciente (id_paciente);
ALTER TABLE turno        ADD INDEX idx_turno_paciente (id_paciente), ADD INDEX idx_turno_profesional (id_profesional);
ALTER TABLE anamnesis    ADD INDEX idx_anamnesis_paciente (id_paciente);
ALTER TABLE medidas      ADD INDEX idx_medidas_paciente (id_paciente);
ALTER TABLE trat_paciente ADD INDEX idx_tratpac_paciente (id_paciente), ADD INDEX idx_tratpac_histo (id_histo);
