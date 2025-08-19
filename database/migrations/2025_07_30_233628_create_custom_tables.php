<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tablas independientes
        Schema::create('estado_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('medio_recepciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->timestamps();
        });

        Schema::create('tipo_solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->timestamps();
        });

        // Grupos y usuarios
        Schema::create('grupos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('creador_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nombre', 100);
            $table->string('descripcion', 255)->nullable();
            $table->string('contrasena')->nullable();
            $table->string('codigo', 20)->unique();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('grupo_usuario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grupo_id')->constrained('grupos')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('es_administrador')->default(false);
            $table->boolean('bloqueado')->default(false);
            $table->timestamps();
            $table->unique(['grupo_id', 'usuario_id']);
        });

        // Solicitudes
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_radicado', 100)->unique();
            $table->foreignId('tipo_solicitud_id')->constrained('tipo_solicitudes');
            $table->string('remitente');
            $table->text('asunto')->nullable();
            $table->text('contenido')->nullable();
            $table->foreignId('medio_recepcion_id')->constrained('medio_recepciones');
            $table->date('fecha_ingreso');
            $table->date('fecha_vencimiento')->nullable();
            $table->foreignId('usuario_id')->constrained('users');
            $table->foreignId('estado_id')->constrained('estado_solicitudes');
            $table->boolean('completada')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        // Participaciones en solicitud (solo relación)
        Schema::create('participaciones_chat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('grupo_id')->nullable()->constrained('grupos')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['solicitud_id', 'usuario_id', 'grupo_id'], 'participacion_unica');
        });

        // Actividad del chat (último visto, mensajes no leídos, etc.)
        Schema::create('actividad_chat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participacion_id')->constrained('participaciones_chat')->cascadeOnDelete();
            $table->dateTime('ultimo_visto')->nullable();
            $table->boolean('activo')->default(true);
            $table->unsignedInteger('mensajes_no_leidos')->default(0);
            $table->timestamps();
        });

        // Mensajes dentro de solicitud
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $table->foreignId('remitente_id')->constrained('users')->cascadeOnDelete();
            $table->text('contenido')->nullable();;
            $table->boolean('destacado')->default(false); // mensaje resaltado
            $table->timestamps();
        });

        // Documentos asociados a solicitudes o mensajes
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ruta');
            $table->string('tipo')->nullable();
            $table->float('tamano_mb');
            $table->foreignId('solicitud_id')->nullable()->constrained('solicitudes')->nullOnDelete();
            $table->foreignId('mensaje_id')->nullable()->constrained('mensajes')->nullOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Notificaciones
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->text('mensaje');
            $table->dateTime('fecha_envio');
            $table->boolean('leida')->default(false);
            $table->string('tipo', 100);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notificaciones');
        Schema::dropIfExists('documentos');
        Schema::dropIfExists('mensajes');
        Schema::dropIfExists('actividad_chat');
        Schema::dropIfExists('participaciones_chat');
        Schema::dropIfExists('solicitudes');
        Schema::dropIfExists('grupo_usuario');
        Schema::dropIfExists('grupos');
        Schema::dropIfExists('tipo_solicitudes');
        Schema::dropIfExists('medio_recepciones');
        Schema::dropIfExists('estado_solicitudes');
    }
};
