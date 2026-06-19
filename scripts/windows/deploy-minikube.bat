@echo off
REM Author: HAMAILI Ahmed-IMAD
cd /d %~dp0\..\..
FOR /f "tokens=*" %%i IN ('minikube docker-env --shell cmd') DO %%i
call scripts\windows\build-images.bat
kubectl apply -k k8s\base
kubectl -n allocation-app rollout status deployment/allocation-web
kubectl -n allocation-app get pods,svc
