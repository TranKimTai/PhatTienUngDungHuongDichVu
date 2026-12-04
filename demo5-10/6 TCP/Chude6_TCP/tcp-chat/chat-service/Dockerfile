FROM node:18-alpine
WORKDIR /app
COPY chat-service/package.json ./chat-service/
RUN cd chat-service && npm install
COPY shared ./shared
COPY chat-service ./chat-service

WORKDIR /app/chat-service
CMD ["npm", "start"]