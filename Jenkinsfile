pipeline {
    // Menjalankan pipeline pada Jenkins agent mana pun
    agent any

    // Memicu build secara otomatis ketika ada push ke GitHub
    triggers {
        githubPush()
    }

    stages {
        stage('Install Dependencies (Composer)') {
            steps {
                echo 'Installing PHP dependencies (Composer)...'
                // Perintah untuk menginstal PHPUnit
                // Gunakan 'sh' jika Jenkins agent Anda adalah Linux/macOS
                // Gunakan 'powershell' jika Jenkins agent Anda adalah Windows
                script {
                    if (isUnix()) {
                        sh 'composer install --no-dev'
                    } else {
                        powershell 'composer install'
                    }
                }
            }
        }

        stage('Unit Test (PHPUnit)') {
            steps {
                echo 'Running PHPUnit tests...'
                // Jalankan PHPUnit
                script {
                    if (isUnix()) {
                        sh './vendor/bin/phpunit'
                    } else {
                        // Perintah standar untuk Windows/powershell
                        powershell 'php vendor/bin/phpunit'
                    }
                }
            }
        }

        stage('Execute PHP Program') {
            steps {
                echo 'Running PHP index.php using powershell...'
                // Eksekusi kode PHP sesuai permintaan tugas
                // Asumsi Agent Jenkins adalah Windows karena permintaan menggunakan 'powershell'
                powershell 'php index.php'
            }
        }
    }
}